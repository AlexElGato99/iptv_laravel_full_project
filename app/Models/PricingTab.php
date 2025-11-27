<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class PricingTab extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'device_count',
        'sorting',
        'status',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    public function plans()
    {
        return $this->hasMany(PricingPlan::class)->orderBy('sorting');
    }

    public function activePlans()
    {
        return $this->hasMany(PricingPlan::class)->where('status', 'active')->orderBy('sorting');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->orderBy('sorting');
    }
}
