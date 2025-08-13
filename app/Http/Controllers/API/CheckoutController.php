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
use Illuminate\Support\Facades\Validator;
use Stripe\TaxRate;

class CheckoutController extends Controller
{
    use apiresponse;
    public function __construct()
    {
        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
    }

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

        $bid  = ProductBid::find($request->bid_id);
        $user = auth()->user();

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

        try {
            // Tax Management
            $state   = auth()->user()->state;
            $taxRate = State::where('slug', $state)->first();
            if (! $taxRate || ! $taxRate->stripe_tax_rate_id) {
                $taxRate = $this->createTaxRateInStripe($taxRate->slug);
            }

            $tax_rate_id = $taxRate->stripe_tax_rate_id;

            // It will be dynamic based on product(Future work)
            $shipping_rate = $product->shipping_cost;

            // Create the payment record first
            $payment = Payment::create([
                'product_bid_id' => $bid->id,
                'user_id'        => auth()->id(),
                'amount'         => $bid->amount,
                'payment_method' => 'stripe',
                'status'         => 'pending',
            ]);

            //  Create the Stripe Checkout session
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types'        => ['card'],
                'line_items'                  => [[
                    'price_data' => [
                        'currency'     => 'usd',
                        'product_data' => [
                            'name' => 'Winning bid for: ' . $product->name,
                        ],
                        'unit_amount'  => intval($bid->amount * 100),
                    ],
                    'quantity'   => 1,
                    'tax_rates'  => [$tax_rate_id],
                ]],
                'mode'                => 'payment',
                'payment_intent_data' => [
                    'capture_method' => 'manual', // payment holds until capture
                    'application_fee_amount' => intval($bid->amount * 100 * 0.10), // 10% platform fee
                    'transfer_data'          => [
                        'destination' => $seller->stripe_account_id,
                    ],
                ],
                'customer_email'              => auth()->user()->email,
                'success_url'                 => route('onboading.payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'                  => route('onboading.payment.error'),
                'metadata'                    => [
                    'type'           => 'auction',
                    'payment_id'     => $payment->id,
                    'product_bid_id' => $bid->id,
                    'user_id'        => auth()->id(),
                    'tax'            => $taxRate->percentage,
                    'shipping'       => $shipping_rate,
                ],
                'shipping_address_collection' => [
                    'allowed_countries' => ['US'],
                ],
                'shipping_options'            => [
                    [
                        'shipping_rate_data' => [
                            'type'         => 'fixed_amount',
                            'fixed_amount' => [
                                'amount'   => intval($shipping_rate * 100), // Shipping in cents
                                'currency' => 'usd',
                            ],
                            'display_name' => 'Standard Shipping',
                        ],
                    ],
                ],
            ]);

            return $this->success(['checkout_url' => $session->url], "Stripe Checkout Session created.");
        } catch (\Exception $e) {
            return $this->error([], "Stripe Error: " . $e->getMessage(), 500);
        }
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

        $lineItems   = [];
        $totalAmount = 0;
        $seller      = null;
        $totalShipping = 0;
        $totalTax    = 0;

        // Tax Management
        $state = auth()->user()->state;
        $taxRate = State::where('slug', $state)->first();

        if (!$taxRate) {
            return $this->error([], "Tax rate not found for state: {$state}", 400);
        }

        if (!$taxRate->stripe_tax_rate_id) {
            $taxRate = $this->createTaxRateInStripe($state);
            if (!$taxRate) {
                return $this->error([], "Failed to create tax rate for state: {$state}", 400);
            }
        }

        $tax_rate_id = $taxRate->stripe_tax_rate_id;
        $taxPercentage = $taxRate->percentage;

        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            $quantity = $item['quantity'];
            $unitAmount = $product->price;
            $shipping_rate = $product->shipping_cost;

            if (!$product->user || !$product->user->stripe_account_id) {
                return $this->error([], "Seller for product {$product->id} is not connected to Stripe.", 400);
            }

            if (!$seller) {
                $seller = $product->user;
            } elseif ($seller->id !== $product->user->id) {
                return $this->error([], "All products must belong to the same seller for a single checkout.", 400);
            }

            // Calculate subtotal for this item (before tax)
            $subtotal = $unitAmount * $quantity;
            // Calculate tax for this item
            $itemTax = $subtotal * ($taxPercentage / 100);
            $totalTax += $itemTax;

            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'usd',
                    'unit_amount'  => intval($unitAmount * 100), // Price in cents, excluding tax
                    'product_data' => [
                        'name' => $product->title ?: 'Unnamed Product',
                    ],
                ],
                'quantity'   => $quantity,
                'tax_rates'  => [$tax_rate_id], // Stripe applies tax automatically
            ];

            $totalAmount += $subtotal;
            $totalShipping += $shipping_rate * $quantity;
        }

        // Total amount including tax for payment record
        $totalAmountWithTax = $totalAmount + $totalTax;

        try {
            // Save payment record with total including tax
            $payment = Payment::create([
                'user_id'        => auth()->id(),
                'amount'         => $totalAmountWithTax,
                'payment_method' => 'stripe',
                'status'         => 'pending',
            ]);

            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items'           => $lineItems,
                'mode'                 => 'payment',
                'payment_intent_data'  => [
                    'capture_method' => 'manual', // payment holds until capture
                    'application_fee_amount' => intval($totalAmount * 100 * 0.10), // 10% platform fee on subtotal (excluding tax)
                    'transfer_data'          => [
                        'destination' => $seller->stripe_account_id,
                    ],
                ],
                'customer_email'       => auth()->user()->email,
                'success_url'          => route('onboading.payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'           => route('onboading.payment.error'),
                'metadata'             => [
                    'type'           => 'checkout',
                    'payment_id'     => $payment->id,
                    'user_id'        => auth()->id(),
                    'items'          => json_encode($request->items),
                    'tax'            => $totalTax,
                    'tax_percentage' => $taxPercentage,
                    'total_shipping' => $totalShipping,
                    'subtotal'       => $totalAmount,
                    'total_with_tax' => $totalAmountWithTax,
                ],
                'shipping_address_collection' => [
                    'allowed_countries' => ['US'],
                ],
                'shipping_options' => [
                    [
                        'shipping_rate_data' => [
                            'type'         => 'fixed_amount',
                            'fixed_amount' => [
                                'amount'   => intval($totalShipping * 100),
                                'currency' => 'usd',
                            ],
                            'display_name' => 'Standard Shipping',
                        ],
                    ],
                ],
            ]);

            return $this->success(['checkout_url' => $session->url], "Stripe Checkout Session created.");
        } catch (Exception $e) {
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
        return redirect()->away('http://localhost:5173/success');
    }

    public function error1()
    {
        return redirect()->away('http://localhost:5173/error');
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

        $lineItems   = [];
        $totalAmount = 0;
        $seller      = null;

        $totalShipping = 0;

        // Tax Management
        $state   = auth()->user()->state;
        $taxRate = State::where('slug', $state)->first();
        if (! $taxRate || ! $taxRate->stripe_tax_rate_id) {
            $taxRate = $this->createTaxRateInStripe($taxRate->slug);
        }

        $tax_rate_id = $taxRate->stripe_tax_rate_id;

        foreach ($request->items as $item) {
            $product    = Product::find($item['product_id']);
            $quantity   = $item['quantity'];
            $unitAmount = $product->price;

            // It will be dynamic based on product(Future work)
            $shipping_rate = $product->shipping_cost;

            if (! $product->user || ! $product->user->stripe_account_id) {
                return $this->error([], "Seller for product {$product->id} is not connected to Stripe.", 400);
            }

            if (! $seller) {
                $seller = $product->user; // Assume same seller for all items
            } elseif ($seller->id !== $product->user->id) {
                return $this->error([], "All products must belong to the same seller for a single checkout.", 400);
            }

            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'usd',
                    'unit_amount'  => intval($unitAmount * 100),
                    'product_data' => [
                        'name' => $product->title ?: 'Unnamed Product',
                    ],
                ],
                'quantity'   => $quantity,
                'tax_rates'  => [$tax_rate_id],
            ];

            $totalAmount += $unitAmount * $quantity;
            $totalShipping += $shipping_rate * $quantity;
        }

        try {

            // Save payment record
            $payment = Payment::create([
                'user_id'        => auth()->id(),
                'amount'         => $totalAmount,
                'payment_method' => 'stripe',
                'status'         => 'pending',
            ]);

            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items'           => $lineItems,
                'mode'                 => 'payment',
                'payment_intent_data'  => [
                    'application_fee_amount' => intval($totalAmount * 100 * 0.10), // 10% platform fee
                    'transfer_data'          => [
                        'destination' => $seller->stripe_account_id,
                    ],
                ],
                'customer_email'       => auth()->user()->email,
                'success_url'          => route('onboading.payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'           => route('onboading.payment.error'),
                'metadata'             => [
                    'type'           => 'checkout',
                    'payment_id'     => $payment->id,
                    'user_id'        => auth()->id(),
                    'items'          => json_encode($request->items),
                    'tax'            => $taxRate->percentage,
                    'total_shipping' => $totalShipping,
                ],
                 'shipping_address_collection' => [
                    'allowed_countries' => ['US'],
                ],
                'shipping_options'            => [
                    [
                        'shipping_rate_data' => [
                            'type'         => 'fixed_amount',
                            'fixed_amount' => [
                                'amount'   => intval($totalShipping * 100),
                                'currency' => 'usd',
                            ],
                            'display_name' => 'Standard Shipping',
                        ],
                    ],
                ],
            ]);

            return $this->success(['checkout_url' => $session->url], "Stripe Checkout Session created.");
        } catch (\Exception $e) {
            return $this->error([], "Stripe Error: " . $e->getMessage(), 500);
        }
    }
}
