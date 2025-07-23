<?php

namespace App\Http\Controllers\API\Seller;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Stripe\Account;
use Stripe\AccountLink;
use Stripe\Exception\ApiErrorException;
use Stripe\Stripe;

class StripeAccountController extends Controller
{
    use apiresponse;

    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * createConnectedAccount
     */
    public function createConnectedAccount()
    {
        $auth = auth()->user();
        if (! $auth || $auth->type !== 'seller') {
            return $this->error([], 'You are not authorized to create a Stripe account.', 403);
        }

        if (empty($auth->email)) {
            return $this->error([], 'Your email is required to set up a Stripe account.', 400);
        }

        try {
            if (empty($auth->stripe_account_id)) {
                $account = \Stripe\Account::create([
                    'type'         => 'express',
                    'email'        => $auth->email,
                    'capabilities' => [
                        'card_payments' => ['requested' => true],
                        'transfers'     => ['requested' => true],
                    ],
                ]);

                $auth->stripe_account_id = $account->id;
                $auth->save();
            } else {
                $account = \Stripe\Account::retrieve($auth->stripe_account_id);
            }

            // Check if account is fully connected
            if ($account->charges_enabled && $account->payouts_enabled) {
                $loginLink = \Stripe\Account::createLoginLink($account->id);
                return $this->success(['dashboard_url'=> $loginLink->url], 'Stripe account is fully connected.', 200);
            }
            $accountLink = \Stripe\AccountLink::create([
                'account'     => $account->id,
                'refresh_url' => route('stripe.refresh', ['userId' => $auth->id]),
                'return_url'  => route('stripe.success', ['userId' => $auth->id]),
                'type'        => 'account_onboarding',
            ]);

            $data = [
                'onboard_complete'  => $auth->onboard_complete,
                'stripe_account_id' => $account->id,
                'onboarding_url'    => $accountLink->url,
            ];
            return $this->success($data, 'Stripe account created successfully', 200);
        } catch (ApiErrorException $e) {
            return $this->error([], 'Stripe API Error: ' . $e->getMessage(), 500);
        } catch (\Exception $e) {
            return $this->error([], 'General Error: ' . $e->getMessage(), 500);
        }
    }

    public function refresh($userId): \Illuminate\Foundation\Application  | \Illuminate\Routing\Redirector  | \Illuminate\Http\RedirectResponse
    {
        // Check if the masjid exists
        $user = User::find($userId);

        $link = AccountLink::create([
            'account'     => $user->stripe_account_id,
            'refresh_url' => route('stripe.refresh', ['userId' => $user->id]),
            'return_url'  => route('stripe.success', ['userId' => $user->id]),
            'type'        => 'account_onboarding',
        ]);

        return redirect($link->url);
    }

    /**
     * Stripe success connect endpoint. Redirected to after successful setup
     * of stripe account. This endpoint checks if the stripe account is set
     * up successfully and returns a success message if it is.
     *
     * @param int $userId The user ID of the seller.
     *
     * @return Response Success message if the stripe account is set up.
     */
    public function successConnect($userId)
    {
        // Check if the masjid exists
        $user = User::find($userId);

        //check masjid has stripe account or not if Setup Donation
        $stripeCheck = Helper::checkStripeOnboarding($user, "Onboarding is incomplete. Some required information is missing to fully set up your account.");
        if ($stripeCheck !== true) {
            return $stripeCheck;
        }

        return $this->success([], 'Stripe account successfully setup.');
    }

    /**
     * Generate Stripe Account dashboard Link
     */
    public function accountDashboard() // Get api
    {
        try {
            //get current auth
            $auth = auth()->user();

            if ($auth->role != "seller") {
                return $this->error([], 'You are not authorized to access account dashboard.', 403);
            }

            //check account valid or not
            $account = Account::retrieve($auth->stripe_account_id);
            if (empty($account)) {
                return $this->error([], 'Stripe account not found.', 404);
            }

            //account dashboard link generate
            $loginLink = Account::createLoginLink($auth->stripe_account_id);

            $data = [
                'accountUrl' => $loginLink->url,
            ];

            // Redirect the doctor to the Stripe Express Dashboard
            return $this->success($data, 'Stripe account dashboard.');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     * Withdraw
     */
    public function Withdraw(Request $request)
    {
        // Validate incoming request
        $validation = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0.01',
        ]);
        // If validation fails, return error message
        if ($validation->fails()) {
            return $this->error([], $validation->errors()->first(), 422); // Change the HTTP code if needed
        }

        $validatedData = $validation->validated();

        try {
            // Get current authenticated user
            $auth = auth()->user();

            if (! $auth || ! $auth->stripe_account_id) {
                return $this->error([], 'Your Account is not connected.', 404);
            }

            if ($auth->role !== 'seller') {
                return $this->error([], 'You are not authorized to Withdrawal.', 403);
            }

            // Check if the Stripe account is valid
            $account = \Stripe\Account::retrieve($auth->stripe_account_id);
            if (! $account) {
                return $this->error([], 'The Stripe account is invalid or does not exist.', 404);
            }

            // Fetch account balance
            $balance          = \Stripe\Balance::retrieve(['stripe_account' => $auth->stripe_account_id]);
            $availableBalance = 0;

            // Check available balance
            if (! empty($balance->available) && isset($balance->available[0]->amount)) {
                $availableBalance = $balance->available[0]->amount / 100; // Convert to dollars
            }

            // Check if there is enough balance for the withdrawal
            if ($availableBalance <= 0) {
                return $this->error([], 'No available balance to withdraw.', 400);
            }

            // Ensure requested amount is within the available balance
            if ($validatedData['amount'] > $availableBalance) {
                return $this->error([], 'You do not have enough balance to withdraw that amount.', 400);
            }

            // Proceed with payout
            $payout = \Stripe\Payout::create([
                'amount'   => $validatedData['amount'] * 100, // Amount in cents
                'currency' => 'usd',
            ], ['stripe_account' => $auth->stripe_account_id]);

            return $this->success([], 'Withdrawal successful');
        } catch (\Stripe\Exception\ApiErrorException $e) {
            // Handle Stripe API error
            return $this->error([], $e->getError()->message, $e->getHttpStatus() ?? 500);
        } catch (\Exception $e) {
            // Handle general error
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     * This month earning
     */
    public function monthlyEarning()
    {
        // Get current authenticated user
        $auth = auth()->user();

        if (! $auth || ! $auth->stripe_account_id) {
            return $this->sendResponse(['total_earnings' => 0], 'Your Account is not connected.');
        }

        if ($auth->role !== 'driver') {
            return $this->sendError('You are not authorized to Withdrawal.', [], 403);
        }

        // Check if the Stripe account is valid
        $account = \Stripe\Account::retrieve($auth->stripe_account_id);
        if (! $account) {
            return $this->sendResponse(['total_earnings' => 0], 'The Stripe account is invalid or does not exist.');
        }

        // Get the current date and calculate the start and end of the current month
        $startOfMonth = now()->startOfMonth()->timestamp;
        $endOfMonth   = now()->endOfMonth()->timestamp;

        // Fetch payouts for the current month
        try {
            $payouts = \Stripe\Payout::all([
                'created' => [
                    'gte' => $startOfMonth,
                    'lte' => $endOfMonth,
                ],
            ], [
                'stripe_account' => $auth->stripe_account_id,
            ]);

            // Calculate the total balance for the current month
            $totalAmount = 0;
            foreach ($payouts->data as $payout) {
                $totalAmount += $payout->amount;
            }

            // total rides
            $totalRides = Ride::where('driver_id', $auth->id)->where('payment_status', 'success')->where('status', 'completed')->count();

            $data = [
                'total_earnings' => $totalAmount / 100,
                'total_rides'    => $totalRides,
            ];

            // Send the total balance for the current month
            return $this->sendResponse($data, 'Monthly earnings retrieved successfully.');
        } catch (\Exception $e) {
            return $this->sendError('Error fetching payouts: ' . $e->getMessage(), [], 500);
        }
    }
}
