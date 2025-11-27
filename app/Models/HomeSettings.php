<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'featured_channels_title',
        'popular_categories_title',
        'pricing_section_title',
        'featured_channels_slider',
        'popular_categories_slider',
        'supported_devices_title',
        'supported_devices_description',
        'supported_devices_image',
        'world_channels_title',
        'world_channels_description',
        'world_channels_image',
        'faq_section_heading',
        'status'
    ];

    protected $casts = [
        'featured_channels_slider' => 'array',
        'popular_categories_slider' => 'array',
    ];

    /**
     * Get the active home settings instance
     */
    public static function getActive()
    {
        return self::where('status', 'active')->first() ?? self::first() ?? new self([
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
}
