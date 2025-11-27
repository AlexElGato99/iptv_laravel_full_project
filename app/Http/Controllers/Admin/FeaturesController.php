<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FeaturesController extends Controller
{
    public function index()
    {
        $features = Feature::orderBy('order')->get();
        return view('admin.features.index', compact('features'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:500',
                'icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
                'order' => 'nullable|integer',
                'status' => 'required|in:active,inactive',
            ]);

            // Upload icon
            if ($request->hasFile('icon')) {
                $icon = $request->file('icon');
                $iconName = time() . '_' . $icon->getClientOriginalName();
                $icon->storeAs('public/features', $iconName);
                $validated['icon_path'] = 'storage/features/' . $iconName;
            }

            Feature::create($validated);

            return back()->with('success', 'Feature added successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to add feature: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Feature $feature)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:500',
                'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
                'order' => 'nullable|integer',
                'status' => 'required|in:active,inactive',
            ]);

            // Upload new icon if provided
            if ($request->hasFile('icon')) {
                // Delete old icon
                if ($feature->icon_path) {
                    $oldPath = str_replace('storage/', 'public/', $feature->icon_path);
                    Storage::delete($oldPath);
                }

                $icon = $request->file('icon');
                $iconName = time() . '_' . $icon->getClientOriginalName();
                $icon->storeAs('public/features', $iconName);
                $validated['icon_path'] = 'storage/features/' . $iconName;
            }

            $feature->update($validated);

            return back()->with('success', 'Feature updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update feature: ' . $e->getMessage());
        }
    }

    public function destroy(Feature $feature)
    {
        try {
            // Delete icon file
            if ($feature->icon_path) {
                $path = str_replace('storage/', 'public/', $feature->icon_path);
                Storage::delete($path);
            }

            $feature->delete();

            return back()->with('success', 'Feature deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete feature: ' . $e->getMessage());
        }
    }
}
