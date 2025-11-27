<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Tutorial extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'icon_image',
        'sortable',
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

    public function steps()
    {
        return $this->hasMany(TutorialStep::class)->orderBy('step_number');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
