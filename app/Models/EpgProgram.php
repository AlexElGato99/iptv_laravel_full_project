<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EpgProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'epg_id',
        'title',
        'description',
        'start_time',
        'end_time',
        'category',
        'icon',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function channel()
    {
        return $this->belongsTo(Channel::class, 'epg_id', 'epg_id');
    }

    public function isLive()
    {
        return now()->between($this->start_time, $this->end_time);
    }
}
