<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductBid;
use App\Models\State;
use App\Traits\apiresponse;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Stripe\TaxRate;

class CheckoutController extends Controller
{
    use apiresponse;
    public function __construct()
    {
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
    }

    // public function store(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'bid_id'         => 'required|exists:product_bids,id',
    //         'payment_method' => 'required|string|in:stripe',
    //         'transaction_id' => 'nullable|string',
    //     ]);

    //     if ($validator->fails()) {
    //         return $this->error([], [$validator->errors()->first()], 422);
    //     }

    //     $bid = ProductBid::find($request->bid_id);

    //     if (! $bid) {
    //         return $this->error([], "Bid not found", 404);
    //     }

    //     if ($bid->user_id !== auth()->id()) {
    //         return $this->error([], "You are not the owner of this bid.", 403);
    //     }

    //     if (! $bid->is_winner) {
    //         return $this->error([], "You are not the winning bidder for this product.", 403);
    //     }

    //     $check = $this->checkauction($bid->product_id);
    //     if (! $check['success']) {
    //         return $this->error([], $check['message'], 400);
    //     }

    //     $existingPayment = Payment::where('product_bid_id', $bid->id)
    //         ->where('user_id', auth()->id())
    //         ->where('payment_method', 'stripe')
    //         ->where('status', 'completed')
    //         ->first();

    //     if ($existingPayment) {
    //         return $this->error([], "Payment has already been made for this bid.", 409);
    //     }

    //     $product = $bid->product;
    //     $seller  = $product->user;

    //     if (! $seller->stripe_account_id) {
    //         return $this->error([], "Seller is not connected to Stripe.", 400);
    //     }

    //     // Tax management
    //     $state   = auth()->user()->state;
    //     $taxRate = State::where('slug', $state)->first();

    //     if (! $taxRate || ! is_numeric($taxRate->percentage)) {
    //         return $this->error([], "Invalid tax rate for your state.", 400);
    //     }

    //     try {
    //         // Core payment calculation
    //         $bid_amount      = $bid->amount;                        // e.g. 100
    //         $shipping_cost   = $product->shipping_cost;             // e.g. 10
    //         $tax_rate        = $taxRate->percentage;                // e.g. 10

    //         $tax_amount = round($bid_amount * ($tax_rate / 100), 2);

    //         $platform_fee    = round($bid_amount * 0.08, 2);                                  // 8.00

    //         $total_amount    = $bid_amount + $shipping_cost + $tax_amount;                   // 121.00
    //         $total_to_seller = round(($bid_amount - $platform_fee) + $shipping_cost, 2);     // 102.00


    //         // Save payment in DB
    //         $payment = Payment::create([
    //             'product_bid_id' => $bid->id,
    //             'user_id'        => auth()->id(),
    //             'amount'         => $total_amount,
    //             'payment_method' => 'stripe',
    //             'status'         => 'pending',
    //         ]);

    //         // Create Stripe Checkout Session
    //         $session = \Stripe\Checkout\Session::create([
    //             'payment_method_types' => ['card'],
    //             'line_items' => [[
    //                 'price_data' => [
    //                     'currency' => 'usd',
    //                     'product_data' => [
    //                         'name' => 'Winning bid for: ' . $product->title,
    //                     ],
    //                     'unit_amount' => intval($total_amount * 100), // Total charge to buyer (including tax)
    //                 ],
    //                 'quantity' => 1,
    //             ]],
    //             'mode' => 'payment',
    //             'payment_intent_data' => [
    //                 'capture_method' => 'manual',
    //                 'transfer_data' => [
    //                     'destination' => $seller->stripe_account_id,
    //                     'amount' => intval($total_to_seller * 100), // Seller gets bid - 8% + shipping
    //                 ],
    //             ],
    //             'customer_email' => auth()->user()->email,
    //             'success_url' => route('onboading.payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
    //             'cancel_url' => route('onboading.payment.error'),
    //             'metadata' => [
    //                 'type'           => 'auction',
    //                 'payment_id'     => $payment->id,
    //                 'product_bid_id' => $bid->id,
    //                 'user_id'        => auth()->id(),
    //                 'bid_amount'     => $bid_amount,
    //                 'platform_fee'   => $platform_fee,
    //                 'tax_rate'       => $tax_rate,
    //                 'tax_amount'     => $tax_amount,
    //                 'shipping'       => $shipping_cost,
    //                 'seller_amount'  => $total_to_seller,
    //             ],
    //             'shipping_address_collection' => [
    //                 'allowed_countries' => ['US'],
    //             ],
    //         ]);

    //         return $this->success(['checkout_url' => $session->url], "Stripe Checkout Session created.");
    //     } catch (\Exception $e) {
    //         return $this->error([], "Stripe Error: " . $e->getMessage(), 500);
    //     }
    // }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bid_id'         => 'required|exists:product_bids,id',
            'payment_method' => 'required|string|in:stripe',
            'transaction_id' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->error([], [$validator->errors()->first()], 422);
        }

        $bid = ProductBid::find($request->bid_id);

        if (! $bid) {
            return $this->error([], "Bid not found", 404);
        }

        if ($bid->user_id !== auth()->id()) {
            return $this->error([], "You are not the owner of this bid.", 403);
        }

        if (! $bid->is_winner) {
            return $this->error([], "You are not the winning bidder for this product.", 403);
        }

        $check = $this->checkauction($bid->product_id);
        if (! $check['success']) {
            return $this->error([], $check['message'], 400);
        }

        $existingPayment = Payment::where('product_bid_id', $bid->id)
            ->where('user_id', auth()->id())
            ->where('payment_method', 'stripe')
            ->where('status', 'completed')
            ->first();

        if ($existingPayment) {
            return $this->error([], "Payment has already been made for this bid.", 409);
        }

        $product = $bid->product;
        $seller  = $product->user;

        if (! $seller->stripe_account_id) {
            return $this->error([], "Seller is not connected to Stripe.", 400);
        }

        // Tax calculation
        $state   = auth()->user()->state;
        $taxRate = State::where('slug', $state)->first();

        if (! $taxRate || ! is_numeric($taxRate->percentage)) {
            return $this->error([], "Invalid tax rate for your state.", 400);
        }

        try {
            // Core amounts
            $bid_amount     = $bid->amount;            // e.g. 100
            $shipping_cost  = $product->shipping_cost; // e.g. 10
            $tax_percentage = $taxRate->percentage;    // e.g. 10%

            // Platform fee = 8% of bid
            $platform_fee   = round($bid_amount * 0.08, 2);

            // Tax
            $tax_amount     = round($bid_amount * ($tax_percentage / 100), 2);

            // Buyer pays total
            $total_amount   = $bid_amount + $shipping_cost + $tax_amount;

            // ✅ Stripe fee (standard 2.9% + $0.30)
            $stripe_fee     = round(($total_amount * 0.029) + 0.30, 2);

            // Seller final payout (bid - platform_fee - stripe_fee + shipping)
            $total_to_seller = round(($bid_amount - $platform_fee - $stripe_fee) + $shipping_cost, 2);

            Log::info('Platform fee: ' . $platform_fee);
            Log::info('Tax amount: ' . $tax_amount);
            Log::info('Stripe fee: ' . $stripe_fee);
            Log::info('Total buyer pays: ' . $total_amount);
            Log::info('Total seller gets (after fee): ' . $total_to_seller);

            $payment = Payment::create([
                'product_bid_id' => $bid->id,
                'user_id'        => auth()->id(),
                'amount'         => $total_amount,
                'payment_method' => 'stripe',
                'status'         => 'pending',
            ]);

            // Stripe Checkout Session
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Winning bid for: ' . $product->title,
                        ],
                        'unit_amount' => intval($total_amount * 100),
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'payment_intent_data' => [
                    'capture_method' => 'manual',

                    // ✅ Admin gets 8% + tax + Stripe fee
                    'application_fee_amount' => intval(($platform_fee + $tax_amount + $stripe_fee) * 100),

                    // ✅ Seller gets (bid - platform_fee - stripe_fee + shipping)
                    'transfer_data' => [
                        'destination' => $seller->stripe_account_id,
                    ],
                ],
                'customer_email' => auth()->user()->email,
                'success_url' => route('onboading.payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('onboading.payment.error'),
                'metadata' => [
                    'type'              => 'auction',
                    'seller_id'         => $seller->id,
                    'payment_id'        => $payment->id,
                    'product_bid_id'    => $bid->id,
                    'user_id'           => auth()->id(),
                    'bid_amount'        => $bid_amount,
                    'platform_fee'      => $platform_fee,
                    'tax_rate'          => $tax_percentage,
                    'tax_amount'        => $tax_amount,
                    'shipping'          => $shipping_cost,
                    'stripe_fee'        => $stripe_fee,
                    'seller_amount'     => $total_to_seller,
                    'total_paid'        => $total_amount,
                ],
                'shipping_address_collection' => [
                    'allowed_countries' => ['US'],
                ],
            ]);

            return $this->success(['checkout_url' => $session->url], "Stripe Checkout Session created.");
        } catch (\Exception $e) {
            return $this->error([], "Stripe Error: " . $e->getMessage(), 500);
        }
    }



    private function checkauction($productId)
    {
        // Example logic (customize this)
        $product = Product::find($productId);

        if (! $product) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        if ($product->auction_end_at && now()->lessThan($product->auction_end_at)) {
            return ['success' => false, 'message' => 'Auction has not ended yet'];
        }

        return ['success' => true];
    }

    public function success1()
    {
        return redirect()->away('https://thehobbynexus.com/success');
    }

    public function error1()
    {
        return redirect()->away('https://thehobbynexus.com/success');
    }

    public function checkout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_method'     => 'required|string|in:stripe',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return $this->error([], [$validator->errors()->first()], 422);
        }

        $lineItems           = [];
        $itemsForCalculation = [];
        $seller              = null;

        // Get tax rate from authenticated user's state
        $state   = auth()->user()->state;
        $taxRate = State::where('slug', $state)->first();

        if (! $taxRate || ! is_numeric($taxRate->percentage)) {
            return $this->error([], "Invalid tax rate for your state.", 400);
        }

        $taxPercentage = $taxRate->percentage;

        foreach ($request->items as $item) {
            $product  = Product::find($item['product_id']);
            $quantity = $item['quantity'];

            if (! $product->user || ! $product->user->stripe_account_id) {
                return $this->error([], "Seller for product {$product->id} is not connected to Stripe.", 400);
            }

            if (! $seller) {
                $seller = $product->user;
            } elseif ($seller->id !== $product->user->id) {
                return $this->error([], "All products must belong to the same seller for a single checkout.", 400);
            }

            $unitPrice     = $product->price;
            $shippingPrice = $product->shipping_cost;

            // Add product line item
            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'usd',
                    'unit_amount'  => round($unitPrice * 100),
                    'product_data' => [
                        'name' => $product->title ?: 'Unnamed Product',
                    ],
                ],
                'quantity' => $quantity,
            ];

            // For calculation
            $itemsForCalculation[] = [
                'price'         => $unitPrice,
                'shipping_cost' => $shippingPrice,
                'quantity'      => $quantity,
            ];
        }

        // Calculate totals
        $paymentDetails = $this->calculatePaymentDetails($itemsForCalculation, $taxPercentage);
        extract($paymentDetails); // Extracts: product_amount, tax_amount, shipping_cost, platform_fee, stripe_fee, total_to_seller, total_amount

        // Add tax as line item
        if ($tax_amount > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'usd',
                    'unit_amount'  => round($tax_amount * 100),
                    'product_data' => [
                        'name' => 'Sales Tax',
                    ],
                ],
                'quantity' => 1,
            ];
        }

        // ✅ Add shipping as line item
        if ($shipping_cost > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'usd',
                    'unit_amount'  => round($shipping_cost * 100),
                    'product_data' => [
                        'name' => 'Shipping',
                    ],
                ],
                'quantity' => 1,
            ];
        }

        try {
            // Create Payment record in DB
            $payment = Payment::create([
                'user_id'        => auth()->id(),
                'amount'         => $total_amount,
                'payment_method' => 'stripe',
                'status'         => 'pending',
            ]);

            // Create Stripe Checkout Session
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items'           => $lineItems,
                'mode'                 => 'payment',
                'payment_intent_data'  => [
                    'capture_method'         => 'manual',

                    'application_fee_amount' => intval(($platform_fee + $tax_amount + $stripe_fee) * 100),

                    'transfer_data'          => [
                        'destination' => $seller->stripe_account_id,
                    ],
                ],
                'customer_email' => auth()->user()->email,
                'success_url'    => route('onboading.payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'     => route('onboading.payment.error'),
                'metadata'       => [
                    'type'          => 'checkout',
                    'payment_id'    => $payment->id,
                    'user_id'       => auth()->id(),
                    'items'         => json_encode($request->items),
                    'tax_rate'      => $tax_rate,
                    'tax_amount'    => $tax_amount,
                    'shipping'      => $shipping_cost,
                    'platform_fee'  => $platform_fee,
                    'stripe_fee'    => $stripe_fee,
                    'seller_amount' => $total_to_seller,
                ],
            ]);

            return $this->success(['checkout_url' => $session->url], "Stripe Checkout Session created.");
        } catch (\Exception $e) {
            return $this->error([], "Stripe Error: " . $e->getMessage(), 500);
        }
    }


    private function calculatePaymentDetails($items, $taxRatePercentage)
    {
        $totalProductAmount = 0;
        $totalShipping      = 0;

        foreach ($items as $item) {
            $quantity     = $item['quantity'] ?? 1;
            $unitPrice    = $item['price'];
            $shippingCost = $item['shipping_cost'];

            $totalProductAmount += $unitPrice * $quantity;
            $totalShipping      += $shippingCost * $quantity;
        }

        // Tax & platform fee
        $taxAmount   = round($totalProductAmount * ($taxRatePercentage / 100), 2);
        $platformFee = round($totalProductAmount * 0.08, 2); // 8% platform fee

        // Buyer pays this much
        $totalAmount = round($totalProductAmount + $totalShipping + $taxAmount, 2);

        // Stripe fee (default 2.9% + $0.30)
        $stripeFee = round(($totalAmount * 0.029) + 0.30, 2);

        // Seller gets (products - platformFee - stripeFee + shipping)
        $amountToSeller = round(($totalProductAmount - $platformFee - $stripeFee) + $totalShipping, 2);

        return [
            'product_amount'   => round($totalProductAmount, 2),
            'shipping_cost'    => round($totalShipping, 2),
            'tax_amount'       => $taxAmount,
            'tax_rate'         => $taxRatePercentage,
            'platform_fee'     => $platformFee,
            'stripe_fee'       => $stripeFee,
            'total_amount'     => $totalAmount,
            'seller_amount'  => $amountToSeller,
        ];
    }




    // Function to create a tax rate in Stripe if it doesn't exist in the database
    private function createTaxRateInStripe($state)
    {
        // Define the tax rate percentage for each state (you can make this dynamic or store it in the database)
        $tax_percentage = $this->getTaxPercentageByState($state);

        if ($tax_percentage === null) {
            return null;
        }
        // Create the tax rate in Stripe
        $tax_rate = TaxRate::create([
            'display_name' => $state . ' Sales Tax',
            'description'  => 'Sales Tax for ' . $state,
            'jurisdiction' => 'US',
            'percentage'   => $tax_percentage,
            'inclusive'    => false,
        ]);

        // Save the Stripe tax rate ID in your database
        State::where('slug', $state)->update(['stripe_tax_rate_id' => $tax_rate->id]);

        return $tax_rate;
    }

    // Function to get the tax percentage for a specific state
    private function getTaxPercentageByState($state)
    {
        // Retrieve the tax percentage from your database based on the state
        $tax_rate = State::where('slug', $state)->first();
        return $tax_rate ? $tax_rate->percentage : null;
    }
}
