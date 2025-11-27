<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingTab;
use App\Models\PricingPlan;
use Illuminate\Http\Request;

class PricingPlanController extends Controller
{
    public function create(PricingTab $pricingTab)
    {
        return view('admin.pricing.plan-create', compact('pricingTab'));
    }

    public function store(Request $request, PricingTab $pricingTab)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'duration_months' => 'required|integer|min:1',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'popular_badge' => 'nullable|string|max:50',
            'checkout_type' => 'required|in:whatsapp,stripe,paypal,transfer,link',
            'checkout_value' => 'required_if:checkout_type,link,whatsapp|nullable|string',
            'sorting' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
        ]);

        // Clear checkout_value for payment gateways (stripe, paypal, transfer)
        if (in_array($validated['checkout_type'], ['stripe', 'paypal', 'transfer'])) {
            $validated['checkout_value'] = null;
        }

        $validated['pricing_tab_id'] = $pricingTab->id;
        $plan = PricingPlan::create($validated);

        // Handle features
        if ($request->has('features')) {
            foreach ($request->features as $index => $feature) {
                if (!empty($feature)) {
                    $plan->features()->create([
                        'feature_text' => $feature,
                        'sorting' => $index,
                    ]);
                }
            }
        }

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Pricing plan created successfully');
    }

    public function edit(PricingPlan $pricingPlan)
    {
        $pricingPlan->load('features', 'tab');
        
        return view('admin.pricing.plan-edit', compact('pricingPlan'));
    }

    public function update(Request $request, PricingPlan $pricingPlan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'duration_months' => 'required|integer|min:1',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'popular_badge' => 'nullable|string|max:50',
            'checkout_type' => 'required|in:whatsapp,stripe,paypal,transfer,link',
            'checkout_value' => 'required_if:checkout_type,link,whatsapp|nullable|string',
            'sorting' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
        ]);

        // Clear checkout_value for payment gateways (stripe, paypal, transfer)
        if (in_array($validated['checkout_type'], ['stripe', 'paypal', 'transfer'])) {
            $validated['checkout_value'] = null;
        }

        $pricingPlan->update($validated);

        // Update features
        $pricingPlan->features()->delete();
        if ($request->has('features')) {
            foreach ($request->features as $index => $feature) {
                if (!empty($feature)) {
                    $pricingPlan->features()->create([
                        'feature_text' => $feature,
                        'sorting' => $index,
                    ]);
                }
            }
        }

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Pricing plan updated successfully');
    }

    public function destroy(PricingPlan $pricingPlan)
    {
        $pricingPlan->delete();

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Pricing plan deleted successfully');
    }
}
