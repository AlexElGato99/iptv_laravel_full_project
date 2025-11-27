<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'icon_path',
        'order',
        'status',
    ];

    /**
     * Get all active features ordered by order field
     */
    public static function getActive()
    {
        return self::where('status', 'active')
            ->orderBy('order')
            ->get();
    }
}
