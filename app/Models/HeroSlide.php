<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'gradient',
        'button_text',
        'button_url',
        'secondary_button_text',
        'secondary_button_url',
        'sorting',
        'status',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->orderBy('sorting');
    }
}
