<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    protected $fillable = [
        'name',
        'placement',
        'position',
        'body',
        'user_hide',
        'status'
    ];

    /**
     * Get advertisements by placement
     */
    public static function getByPlacement($placement, $limit = null)
    {
        $query = self::where('placement', $placement)
            ->where('status', 'publish')
            ->orderBy('position', 'asc');
        
        if ($limit) {
            $query->limit($limit);
        }
        
        return $query->get();
    }

    /**
     * Get placement options
     */
    public static function getPlacementOptions()
    {
        return [
            'home' => 'Home Page',
            'pricing' => 'Pricing/Subscription Page',
            'channels' => 'Channels Page',
            'other' => 'Other Pages'
        ];
    }
}
