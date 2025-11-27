<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChannelsPageSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChannelsPageController extends Controller
{
    public function index()
    {
        $settings = ChannelsPageSettings::first();
        
        if (!$settings) {
            $settings = ChannelsPageSettings::create([
                'heading' => 'Channels from Every Corner of the World',
                'description' => 'Access thousands of live TV channels from around the globe. Watch your favorite shows, sports, news, and entertainment in multiple languages.',
                'video_url' => 'https://player.vimeo.com/video/916781453?h=2ef70cf25f',
                'image' => null,
                'status' => 'active'
            ]);
        }
        
        return view('admin.channel.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'heading' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'status' => 'required|in:active,inactive',
        ]);

        $settings = ChannelsPageSettings::first();
        
        if (!$settings) {
            $settings = new ChannelsPageSettings();
        }

        $settings->heading = $request->heading;
        $settings->description = $request->description;
        $settings->video_url = $request->video_url;
        $settings->status = $request->status;

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($settings->image && Storage::disk('public')->exists($settings->image)) {
                Storage::disk('public')->delete($settings->image);
            }
            
            $path = $request->file('image')->store('channels-page', 'public');
            $settings->image = $path;
        }

        // Handle image removal
        if ($request->has('remove_image') && $request->remove_image == '1') {
            if ($settings->image && Storage::disk('public')->exists($settings->image)) {
                Storage::disk('public')->delete($settings->image);
            }
            $settings->image = null;
        }

        $settings->save();

        return redirect()->back()->with('success', __('Channels page settings updated successfully'));
    }
}
