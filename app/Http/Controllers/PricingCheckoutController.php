<?php

namespace App\Http\Controllers;

use App\Models\PricingPlan;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PricingCheckoutController extends Controller
{
    public function show(Request $request, PricingPlan $plan)
    {
        $config = [
            'title' => __('Checkout') . ' - ' . $plan->name,
        ];

        // Get the gateway from query string
        $gateway = $request->query('gateway', $plan->checkout_type);

        // Redirect if using WhatsApp or custom link
        if ($plan->checkout_type === 'whatsapp' || $plan->checkout_type === 'link') {
            return redirect($plan->checkout_url);
        }

        return view('pricing.checkout', compact('config', 'plan', 'gateway'));
    }

    public function process(Request $request, PricingPlan $plan)
    {
        $validated = $request->validate([
            'gateway' => 'required|in:stripe,paypal,transfer',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'country' => 'nullable|string|max:100',
            'transfer_proof' => 'required_if:gateway,transfer|nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $gateway = $validated['gateway'];

        // Handle Direct Transfer
        if ($gateway === 'transfer') {
            return $this->processTransfer($request, $plan, $validated);
        }

        // Handle Stripe
        if ($gateway === 'stripe') {
            return $this->processStripe($request, $plan, $validated);
        }

        // Handle PayPal
        if ($gateway === 'paypal') {
            return $this->processPaypal($request, $plan, $validated);
        }

        return back()->with('error', 'Invalid payment gateway');
    }

    private function processTransfer(Request $request, PricingPlan $plan, array $data)
    {
        // Handle file upload
        $proofPath = null;
        if ($request->hasFile('transfer_proof')) {
            $proofPath = $request->file('transfer_proof')->store('transfer-proofs', 'public');
        }

        // Create payment record
        $payment = Payment::create([
            'user_id' => auth()->id() ?? 0,
            'plan_id' => $plan->id,
            'payment_id' => 'TRF-' . strtoupper(Str::random(10)),
            'payment_method' => 'bank_transfer',
            'amount' => $plan->price,
            'currency' => $plan->currency,
            'interval' => $plan->duration_months . '_months',
            'status' => 'pending',
            'coupons' => json_encode([
                'customer_name' => $data['name'],
                'customer_email' => $data['email'],
                'customer_phone' => $data['phone'] ?? null,
                'country' => $data['country'] ?? null,
                'proof_path' => $proofPath,
            ]),
        ]);

        return redirect()->route('pricing.checkout.success', $payment->id)
            ->with('success', 'Transfer request submitted successfully. We will verify and activate your subscription.');
    }

    private function processStripe(Request $request, PricingPlan $plan, array $data)
    {
        try {
            // Get Stripe secret key from settings
            $stripeSecret = config('settings.stripe_secret_key');
            
            if (empty($stripeSecret)) {
                return back()->with('error', 'Stripe is not configured. Please contact support.');
            }

            \Stripe\Stripe::setApiKey($stripeSecret);

            // Create Stripe Checkout Session
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => strtolower($plan->currency === '$' ? 'usd' : ($plan->currency === '€' ? 'eur' : ($plan->currency === '£' ? 'gbp' : 'aed'))),
                        'product_data' => [
                            'name' => $plan->name,
                            'description' => $plan->duration_months . ' ' . ($plan->duration_months == 1 ? 'Month' : 'Months') . ' Subscription',
                        ],
                        'unit_amount' => $plan->price * 100, // Amount in cents
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('pricing.checkout.success.stripe') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('pricing.checkout.cancel'),
                'customer_email' => $data['email'],
                'metadata' => [
                    'plan_id' => $plan->id,
                    'plan_name' => $plan->name,
                    'duration_months' => $plan->duration_months,
                    'customer_name' => $data['name'],
                    'customer_phone' => $data['phone'] ?? '',
                    'country' => $data['country'] ?? '',
                ],
            ]);

            return redirect($session->url);
        } catch (\Exception $e) {
            return back()->with('error', 'Stripe payment failed: ' . $e->getMessage());
        }
    }

    private function processPaypal(Request $request, PricingPlan $plan, array $data)
    {
        try {
            // Get PayPal credentials
            $clientId = config('settings.paypal_client_id');
            $secret = config('settings.paypal_secret');
            $mode = config('settings.paypal_mode', 'sandbox');

            if (empty($clientId) || empty($secret)) {
                return back()->with('error', 'PayPal is not configured. Please contact support.');
            }

            // PayPal API base URL
            $baseUrl = $mode === 'live' 
                ? 'https://api-m.paypal.com' 
                : 'https://api-m.sandbox.paypal.com';

            // Get access token
            $ch = curl_init($baseUrl . '/v1/oauth2/token');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_USERPWD, $clientId . ':' . $secret);
            curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200) {
                return back()->with('error', 'PayPal authentication failed.');
            }

            $auth = json_decode($response);
            $accessToken = $auth->access_token;

            // Create PayPal order
            $currencyCode = $plan->currency === '$' ? 'USD' : ($plan->currency === '€' ? 'EUR' : ($plan->currency === '£' ? 'GBP' : 'AED'));
            
            $orderData = [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'reference_id' => 'PP-' . strtoupper(Str::random(10)),
                    'description' => $plan->name . ' - ' . $plan->duration_months . ' Month(s) Subscription',
                    'amount' => [
                        'currency_code' => $currencyCode,
                        'value' => number_format($plan->price, 2, '.', ''),
                    ],
                ]],
                'application_context' => [
                    'return_url' => route('pricing.checkout.paypal.return'),
                    'cancel_url' => route('pricing.checkout.cancel'),
                    'brand_name' => config('settings.site_name', 'Our Site'),
                    'user_action' => 'PAY_NOW',
                ],
            ];

            $ch = curl_init($baseUrl . '/v2/checkout/orders');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $accessToken,
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($orderData));
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 201) {
                return back()->with('error', 'PayPal order creation failed.');
            }

            $order = json_decode($response);
            
            // Store pending payment with PayPal order ID
            $payment = Payment::create([
                'user_id' => auth()->id() ?? 0,
                'plan_id' => $plan->id,
                'payment_id' => $order->id,
                'payment_method' => 'paypal',
                'amount' => $plan->price,
                'currency' => $currencyCode,
                'interval' => $plan->duration_months . '_months',
                'status' => 'pending',
                'coupons' => json_encode([
                    'customer_name' => $data['name'],
                    'customer_email' => $data['email'],
                    'customer_phone' => $data['phone'] ?? null,
                    'country' => $data['country'] ?? null,
                    'paypal_order_id' => $order->id,
                ]),
            ]);

            // Get approval URL and redirect to PayPal
            foreach ($order->links as $link) {
                if ($link->rel === 'approve') {
                    return redirect($link->href);
                }
            }

            return back()->with('error', 'PayPal approval URL not found.');
        } catch (\Exception $e) {
            return back()->with('error', 'PayPal payment failed: ' . $e->getMessage());
        }
    }

    public function stripeSuccess(Request $request)
    {
        try {
            $sessionId = $request->query('session_id');
            
            if (!$sessionId) {
                return redirect()->route('pricing.checkout.cancel')
                    ->with('error', 'Invalid session');
            }

            // Check if payment already exists
            $paymentRecord = Payment::where('payment_id', $sessionId)->first();
            
            if (!$paymentRecord) {
                // Verify and create payment
                $stripeSecret = config('settings.stripe_secret_key');
                \Stripe\Stripe::setApiKey($stripeSecret);
                $session = \Stripe\Checkout\Session::retrieve($sessionId);

                // Only create payment if session is paid
                if ($session->payment_status === 'paid') {
                    $metadata = $session->metadata;
                    $paymentRecord = Payment::create([
                        'user_id' => auth()->id() ?? 0,
                        'plan_id' => $metadata['plan_id'],
                        'payment_id' => $session->id,
                        'payment_method' => 'stripe',
                        'amount' => $session->amount_total / 100,
                        'currency' => strtoupper($session->currency),
                        'interval' => $metadata['duration_months'] . '_months',
                        'status' => 'completed',
                        'coupons' => json_encode([
                            'customer_name' => $metadata['customer_name'] ?? '',
                            'customer_email' => $session->customer_email,
                            'customer_phone' => $metadata['customer_phone'] ?? '',
                            'country' => $metadata['country'] ?? '',
                            'stripe_payment_intent' => $session->payment_intent,
                        ]),
                    ]);
                    
                    // Activate subscription for completed payment
                    $this->activateUserSubscription($paymentRecord);
                } else {
                    return redirect()->route('pricing.checkout.cancel')
                        ->with('error', 'Payment not completed');
                }
            }
            
            return redirect()->route('pricing.checkout.success', $paymentRecord->id);
        } catch (\Exception $e) {
            return redirect()->route('pricing.checkout.cancel')
                ->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }

    public function success(Request $request, $payment)
    {
        $config = [
            'title' => __('Payment Successful'),
        ];

        // Find payment by ID
        $paymentRecord = Payment::with(['plan.tab'])->find($payment);

        return view('pricing.success', compact('config', 'paymentRecord'));
    }

    public function paypalReturn(Request $request)
    {
        try {
            $token = $request->query('token'); // PayPal order ID
            
            if (!$token) {
                return redirect()->route('pricing.checkout.cancel');
            }

            // Get PayPal credentials
            $clientId = config('settings.paypal_client_id');
            $secret = config('settings.paypal_secret');
            $mode = config('settings.paypal_mode', 'sandbox');
            
            $baseUrl = $mode === 'live' 
                ? 'https://api-m.paypal.com' 
                : 'https://api-m.sandbox.paypal.com';

            // Get access token
            $ch = curl_init($baseUrl . '/v1/oauth2/token');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_USERPWD, $clientId . ':' . $secret);
            curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
            $response = curl_exec($ch);
            curl_close($ch);

            $auth = json_decode($response);
            $accessToken = $auth->access_token;

            // Capture the payment
            $ch = curl_init($baseUrl . '/v2/checkout/orders/' . $token . '/capture');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $accessToken,
            ]);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $capture = json_decode($response);

            // Find payment record
            $payment = Payment::where('payment_id', $token)->first();

            if ($payment && $capture->status === 'COMPLETED') {
                // Update payment to completed
                $payment->update(['status' => 'completed']);
                
                // Activate subscription for completed payment
                $this->activateUserSubscription($payment);
                
                return redirect()->route('pricing.checkout.success', $payment->id);
            }

            return redirect()->route('pricing.checkout.cancel');
        } catch (\Exception $e) {
            return redirect()->route('pricing.checkout.cancel')
                ->with('error', 'PayPal verification failed: ' . $e->getMessage());
        }
    }

    public function cancel()
    {
        $config = [
            'title' => __('Payment Cancelled'),
        ];

        return view('pricing.cancel', compact('config'));
    }

    /**
     * Activate user subscription based on completed payment
     */
    private function activateUserSubscription(Payment $payment)
    {
        // Only activate if user is logged in
        if (!$payment->user_id || $payment->user_id == 0) {
            return;
        }

        $user = $payment->user;
        
        if (!$user) {
            return;
        }

        // Calculate subscription end date based on interval
        $durationMonths = (int) str_replace('_months', '', $payment->interval);
        $endsAt = now()->addMonths($durationMonths);

        // Get full plan name with tab
        $tabName = $payment->plan->tab->name ?? '';
        $planName = $payment->plan->name ?? 'Subscription Plan';
        $fullPlanName = $tabName ? $tabName . ' - ' . $planName : $planName;

        // Update user subscription details
        $user->update([
            'plan_id' => $payment->plan_id,
            'plan_name' => $fullPlanName,
            'plan_amount' => $payment->amount,
            'plan_currency' => $payment->currency,
            'plan_interval' => $payment->interval,
            'plan_payment_method' => $payment->payment_method,
            'plan_subscription_status' => 'active',
            'plan_created_at' => now(),
            'plan_ends_at' => $endsAt,
        ]);
    }
}
