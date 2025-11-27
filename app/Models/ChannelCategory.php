<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChannelCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'sorting',
        'status',
    ];

    public function channels()
    {
        return $this->hasMany(Channel::class, 'category_id');
    }
}
