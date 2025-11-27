<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingTab;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PricingTabController extends Controller
{
    public function index()
    {
        $tabs = PricingTab::withCount('plans')->orderBy('sorting')->get();
        
        return view('admin.pricing.index', compact('tabs'));
    }

    public function create()
    {
        return view('admin.pricing.tab-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'device_count' => 'required|integer|min:1',
            'sorting' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
        ]);

        PricingTab::create($validated);

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Pricing tab created successfully');
    }

    public function edit(PricingTab $pricingTab)
    {
        return view('admin.pricing.tab-edit', compact('pricingTab'));
    }

    public function update(Request $request, PricingTab $pricingTab)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'device_count' => 'required|integer|min:1',
            'sorting' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
        ]);

        $pricingTab->update($validated);

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Pricing tab updated successfully');
    }

    public function destroy(PricingTab $pricingTab)
    {
        $pricingTab->delete();

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Pricing tab deleted successfully');
    }
}
