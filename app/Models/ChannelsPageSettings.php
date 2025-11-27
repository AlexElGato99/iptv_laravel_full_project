<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChannelsPageSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'heading',
        'description',
        'video_url',
        'image',
        'status',
    ];

    public static function getActive()
    {
        $settings = self::where('status', 'active')->first();
        
        if (!$settings) {
            // Return default values if no settings found
            return (object) [
                'heading' => 'Channels from Every Corner of the World',
                'description' => 'Access thousands of live TV channels from around the globe. Watch your favorite shows, sports, news, and entertainment in multiple languages.',
                'video_url' => 'https://player.vimeo.com/video/916781453?h=2ef70cf25f',
                'image' => null,
                'status' => 'active',
            ];
        }
        
        return $settings;
    }
}
