<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PricingPlan;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $config = [
            'title' => __('Orders Management'),
            'heading' => __('Orders'),
            'nav' => 'order',
        ];

        $query = Payment::with(['user', 'plan.tab'])->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Search by payment_id or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('payment_id', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('email', 'LIKE', "%{$search}%");
                  });
            });
        }

        $payments = $query->paginate(20);

        return view('admin.order.index', compact('config', 'payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['user', 'plan.tab']);
        $metadata = json_decode($payment->coupons, true) ?? [];

        $config = [
            'title' => __('Order Details'),
            'heading' => __('Order') . ' #' . $payment->payment_id,
            'nav' => 'order',
        ];

        return view('admin.order.show', compact('config', 'payment', 'metadata'));
    }

    public function updateStatus(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => 'required|in:pending,completed,failed,refunded',
        ]);

        $oldStatus = $payment->status;
        
        $payment->update([
            'status' => $request->status,
        ]);

        // If status changed to completed, activate the user's subscription
        if ($request->status === 'completed' && $oldStatus !== 'completed') {
            $result = $this->activateSubscription($payment);
            if ($result === false) {
                return redirect()->back()->with('warning', __('Order status updated, but user subscription could not be activated. User ID: ') . $payment->user_id);
            }
        }

        // If status changed from completed to failed/refunded, deactivate the subscription
        if (in_array($request->status, ['failed', 'refunded']) && $oldStatus === 'completed') {
            $this->deactivateSubscription($payment);
        }

        return redirect()->back()->with('success', __('Order status updated successfully. Subscription activated.'));
    }

    /**
     * Activate user subscription based on payment
     */
    protected function activateSubscription(Payment $payment)
    {
        // Check if payment has a valid user
        if (!$payment->user_id || $payment->user_id == 0) {
            \Log::warning('Cannot activate subscription: No user associated with payment', [
                'payment_id' => $payment->id,
                'user_id' => $payment->user_id
            ]);
            return false;
        }

        $user = $payment->user;
        
        if (!$user) {
            \Log::warning('Cannot activate subscription: User not found', [
                'payment_id' => $payment->id,
                'user_id' => $payment->user_id
            ]);
            return false;
        }

        // Calculate subscription end date based on interval
        $durationMonths = (int) str_replace('_months', '', $payment->interval);
        $endsAt = now()->addMonths($durationMonths);

        // Get full plan name with tab
        $tabName = $payment->plan->tab->name ?? '';
        $planName = $payment->plan->name ?? 'Subscription Plan';
        $fullPlanName = $tabName ? $tabName . ' - ' . $planName : $planName;

        // Update user subscription details
        $updated = $user->update([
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

        \Log::info('Subscription activated', [
            'payment_id' => $payment->id,
            'user_id' => $user->id,
            'plan_id' => $payment->plan_id,
            'plan_name' => $fullPlanName,
            'ends_at' => $endsAt,
            'update_result' => $updated
        ]);

        return true;
    }

    /**
     * Deactivate user subscription
     */
    protected function deactivateSubscription(Payment $payment)
    {
        $user = $payment->user;
        
        if (!$user) {
            return;
        }

        // Clear subscription details
        $user->update([
            'plan_id' => null,
            'plan_name' => null,
            'plan_amount' => null,
            'plan_currency' => null,
            'plan_interval' => null,
            'plan_payment_method' => null,
            'plan_subscription_status' => null,
            'plan_created_at' => null,
            'plan_ends_at' => null,
        ]);
    }
}
