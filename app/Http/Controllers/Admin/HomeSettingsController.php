<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeSettingsController extends Controller
{
    public function index()
    {
        $settings = HomeSettings::first();
        
        if (!$settings) {
            $settings = HomeSettings::create([
                'featured_channels_title' => 'Featured Channels',
                'popular_categories_title' => 'Popular Categories',
                'pricing_section_title' => 'Choose Your Perfect Plan',
                'featured_channels_slider' => [],
                'popular_categories_slider' => [],
                'supported_devices_title' => 'Supported Devices',
                'supported_devices_description' => 'Watch your favorite content on any device - Smart TV, Mobile, Tablet, PC, and more. Our service is compatible with all major platforms.',
                'world_channels_title' => 'Channels from Every Corner of the World',
                'world_channels_description' => 'Access thousands of channels from around the globe. From local favorites to international hits, we bring the world to your screen.',
                'faq_section_heading' => 'Frequently Asked Questions',
                'status' => 'active'
            ]);
        }
        
        $faqs = \App\Models\Faq::orderBy('order', 'asc')->get();
        
        return view('admin.home-settings.index', compact('settings', 'faqs'));
    }

    public function updateTitles(Request $request)
    {
        $request->validate([
            'featured_channels_title' => 'required|string|max:255',
            'popular_categories_title' => 'required|string|max:255',
            'pricing_section_title' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $settings = HomeSettings::first();
        
        if (!$settings) {
            $settings = new HomeSettings();
        }

        $settings->featured_channels_title = $request->featured_channels_title;
        $settings->popular_categories_title = $request->popular_categories_title;
        $settings->pricing_section_title = $request->pricing_section_title;
        $settings->status = $request->status;
        $settings->save();

        return redirect()->back()->with('success', __('Titles and status updated successfully'));
    }

    public function updateFeaturedSlider(Request $request)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $settings = HomeSettings::first();
        
        if (!$settings) {
            return redirect()->back()->with('error', __('Settings not found'));
        }

        if ($request->hasFile('images')) {
            $existingImages = $settings->featured_channels_slider ?? [];
            
            foreach ($request->file('images') as $image) {
                $path = $image->store('featured-channels-slider', 'public');
                $existingImages[] = $path;
            }
            
            $settings->featured_channels_slider = $existingImages;
            $settings->save();

            return redirect()->back()->with('success', __('Featured slider images uploaded successfully'));
        }

        return redirect()->back()->with('error', __('No images selected'));
    }

    public function updatePopularSlider(Request $request)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $settings = HomeSettings::first();
        
        if (!$settings) {
            return redirect()->back()->with('error', __('Settings not found'));
        }

        if ($request->hasFile('images')) {
            $existingImages = $settings->popular_categories_slider ?? [];
            
            foreach ($request->file('images') as $image) {
                $path = $image->store('popular-categories-slider', 'public');
                $existingImages[] = $path;
            }
            
            $settings->popular_categories_slider = $existingImages;
            $settings->save();

            return redirect()->back()->with('success', __('Popular slider images uploaded successfully'));
        }

        return redirect()->back()->with('error', __('No images selected'));
    }

    public function deleteImage(Request $request)
    {
        $request->validate([
            'image_path' => 'required|string',
            'slider_type' => 'required|in:featured_channels,popular_categories',
        ]);

        $settings = HomeSettings::first();
        
        if ($settings) {
            $sliderField = $request->slider_type . '_slider';
            $images = $settings->$sliderField ?? [];
            $imageToDelete = $request->image_path;
            
            // Remove from array
            $images = array_filter($images, function($img) use ($imageToDelete) {
                return $img !== $imageToDelete;
            });
            
            // Delete physical file
            if (Storage::disk('public')->exists($imageToDelete)) {
                Storage::disk('public')->delete($imageToDelete);
            }
            
            $settings->$sliderField = array_values($images);
            $settings->save();
        }

        return redirect()->back()->with('success', __('Image deleted successfully'));
    }

    public function updateDevicesSection(Request $request)
    {
        $request->validate([
            'supported_devices_title' => 'nullable|string|max:255',
            'supported_devices_description' => 'nullable|string',
            'supported_devices_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        $settings = HomeSettings::first();
        
        if (!$settings) {
            return redirect()->back()->with('error', __('Settings not found'));
        }

        $settings->supported_devices_title = $request->supported_devices_title;
        $settings->supported_devices_description = $request->supported_devices_description;

        if ($request->hasFile('supported_devices_image')) {
            // Delete old image if exists
            if ($settings->supported_devices_image && Storage::disk('public')->exists($settings->supported_devices_image)) {
                Storage::disk('public')->delete($settings->supported_devices_image);
            }
            
            $path = $request->file('supported_devices_image')->store('home-sections', 'public');
            $settings->supported_devices_image = $path;
        }

        $settings->save();

        return redirect()->back()->with('success', __('Supported Devices section updated successfully'));
    }

    public function updateWorldChannelsSection(Request $request)
    {
        $request->validate([
            'world_channels_title' => 'nullable|string|max:255',
            'world_channels_description' => 'nullable|string',
            'world_channels_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        $settings = HomeSettings::first();
        
        if (!$settings) {
            return redirect()->back()->with('error', __('Settings not found'));
        }

        $settings->world_channels_title = $request->world_channels_title;
        $settings->world_channels_description = $request->world_channels_description;

        if ($request->hasFile('world_channels_image')) {
            // Delete old image if exists
            if ($settings->world_channels_image && Storage::disk('public')->exists($settings->world_channels_image)) {
                Storage::disk('public')->delete($settings->world_channels_image);
            }
            
            $path = $request->file('world_channels_image')->store('home-sections', 'public');
            $settings->world_channels_image = $path;
        }

        $settings->save();

        return redirect()->back()->with('success', __('World Channels section updated successfully'));
    }

    public function updateFaqSectionHeading(Request $request)
    {
        $request->validate([
            'faq_section_heading' => 'nullable|string|max:255',
        ]);

        $settings = HomeSettings::first();
        
        if (!$settings) {
            return redirect()->back()->with('error', __('Settings not found'));
        }

        $settings->faq_section_heading = $request->faq_section_heading;
        $settings->save();

        return redirect()->back()->with('success', __('FAQ section heading updated successfully'));
    }

    public function storeFaq(Request $request)
    {
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'order' => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        \App\Models\Faq::create([
            'question' => $request->question,
            'answer' => $request->answer,
            'order' => $request->order ?? 0,
            'status' => $request->has('status') ? true : false,
        ]);

        return redirect()->back()->with('success', __('FAQ added successfully'));
    }

    public function updateFaq(Request $request, $id)
    {
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'order' => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        $faq = \App\Models\Faq::findOrFail($id);
        
        $faq->update([
            'question' => $request->question,
            'answer' => $request->answer,
            'order' => $request->order ?? 0,
            'status' => $request->has('status') ? true : false,
        ]);

        return redirect()->back()->with('success', __('FAQ updated successfully'));
    }

    public function deleteFaq($id)
    {
        $faq = \App\Models\Faq::findOrFail($id);
        $faq->delete();

        return redirect()->back()->with('success', __('FAQ deleted successfully'));
    }
}
