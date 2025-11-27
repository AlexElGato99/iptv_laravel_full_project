<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('sorting')->get();
        
        $config = [
            'title' => __('Hero Section'),
            'heading' => __('Hero Section'),
            'route' => 'admin.hero.index',
        ];

        return view('admin.hero.index', compact('slides', 'config'));
    }

    public function create()
    {
        $config = [
            'title' => __('Create Hero Slide'),
            'heading' => __('Hero Section'),
            'route' => 'admin.hero.index',
        ];

        return view('admin.hero.create', compact('config'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gradient' => 'required|string',
            'button_text' => 'required|string|max:100',
            'button_url' => 'required|string|max:255',
            'secondary_button_text' => 'required|string|max:100',
            'secondary_button_url' => 'required|string|max:255',
            'sorting' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('hero-slides', 'public');
        }

        HeroSlide::create($validated);

        return redirect()->route('admin.hero.index')->with('success', __('Hero slide created successfully'));
    }

    public function edit(HeroSlide $heroSlide)
    {
        $config = [
            'title' => __('Edit Hero Slide'),
            'heading' => __('Hero Section'),
            'route' => 'admin.hero.index',
        ];

        return view('admin.hero.edit', compact('heroSlide', 'config'));
    }

    public function update(Request $request, HeroSlide $heroSlide)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gradient' => 'required|string',
            'button_text' => 'required|string|max:100',
            'button_url' => 'required|string|max:255',
            'secondary_button_text' => 'required|string|max:100',
            'secondary_button_url' => 'required|string|max:255',
            'sorting' => 'nullable|integer',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($heroSlide->image && Storage::disk('public')->exists($heroSlide->image)) {
                Storage::disk('public')->delete($heroSlide->image);
            }
            $validated['image'] = $request->file('image')->store('hero-slides', 'public');
        }

        $heroSlide->update($validated);

        return redirect()->route('admin.hero.index')->with('success', __('Hero slide updated successfully'));
    }

    public function destroy(HeroSlide $heroSlide)
    {
        // Delete image
        if ($heroSlide->image && Storage::disk('public')->exists($heroSlide->image)) {
            Storage::disk('public')->delete($heroSlide->image);
        }

        $heroSlide->delete();

        return redirect()->route('admin.hero.index')->with('success', __('Hero slide deleted successfully'));
    }
}
