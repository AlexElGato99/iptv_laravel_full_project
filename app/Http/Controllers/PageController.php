<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use App\Mail\Contact;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function show(Request $request,$slug)
    {

        $listing = Page::where('slug', $slug)->firstOrFail() ?? abort(404);
        // Seo
        $new = [$listing->title];
        $old = ['[title]'];

        $config['title'] = trim(str_replace($old, $new, trim(config('settings.page_title'))));
        $config['description'] = trim(str_replace($old, $new, trim(config('settings.page_description'))));

        return view('page.show', compact('config', 'listing', 'request'));
    }

    public function contact(Request $request)
    {

        // Seo
        $config['title'] = __('Contact').' - '.config('settings.title');
        $config['description'] = config('settings.description');

        return view('page.contact', compact('config', 'request'));
    }
    
    public function pricing(Request $request)
    {
        // Seo
        $config['title'] = __('Pricing').' - '.config('settings.title');
        $config['description'] = config('settings.description');
        
        // Fetch dynamic pricing tabs with plans and features
        $pricingTabs = \App\Models\PricingTab::with(['activePlans.features'])
            ->active()
            ->get();

        return view('page.pricing', compact('config', 'request', 'pricingTabs'));
    }
    
    public function tutorial(Request $request)
    {
        // Seo
        $config['title'] = __('Tutorial').' - '.config('settings.title');
        $config['description'] = config('settings.description');

        return view('page.tutorial', compact('config', 'request'));
    }
    
    public function faq(Request $request)
    {
        // Seo
        $config['title'] = __('FAQ').' - '.config('settings.title');
        $config['description'] = config('settings.description');
        
        $faqs = \App\Models\Faq::where('status', true)
            ->orderBy('order', 'asc')
            ->get();

        return view('page.faq', compact('config', 'request', 'faqs'));
    }
    
    public function channels(Request $request)
    {
        // Seo
        $config['title'] = __('Channels').' - '.config('settings.title');
        $config['description'] = config('settings.description');
        
        $settings = \App\Models\ChannelsPageSettings::getActive();

        return view('page.channels', compact('config', 'request', 'settings'));
    }
    
    public function contactmail(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $mailData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ];
        
        try {
            $toEmail = config('settings.to_email') ?: config('mail.from.address') ?: env('MAIL_FROM_ADDRESS');
            
            if (empty($toEmail)) {
                return redirect()->route('contact')->with('error', __('Admin email not configured. Please contact support.'));
            }
            
            Mail::to($toEmail)->send(new Contact($mailData));
            return redirect()->route('contact')->with('success', __('Thank you for contacting us! We will get back to you soon.'));
        } catch (\Exception $e) {
            \Log::error('Contact form mail error: ' . $e->getMessage());
            return redirect()->route('contact')->with('error', __('Failed to send message: ') . $e->getMessage());
        }
    }
}
