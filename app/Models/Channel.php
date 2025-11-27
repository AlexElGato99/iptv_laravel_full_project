<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;

class Channel extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'server_id',
        'logo',
        'stream_url',
        'epg_id',
        'sorting',
        'quality',
        'description',
        'languages',
        'member',
        'status',
    ];

    protected $casts = [
        'languages' => 'array',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    public function category()
    {
        return $this->belongsTo(ChannelCategory::class, 'category_id');
    }

    public function server()
    {
        return $this->belongsTo(Server::class);
    }

    public function epgPrograms()
    {
        return $this->hasMany(EpgProgram::class, 'epg_id', 'epg_id');
    }

    public function getCurrentProgram()
    {
        return $this->epgPrograms()
            ->where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->first();
    }
}
