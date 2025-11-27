<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'host',
        'port',
        'username',
        'password',
        'notes',
        'max_connections',
        'current_connections',
        'status',
    ];

    protected $casts = [
        'port' => 'integer',
        'max_connections' => 'integer',
        'current_connections' => 'integer',
    ];

    public function channels()
    {
        return $this->hasMany(Channel::class);
    }

    public function getFullUrlAttribute()
    {
        return "http://{$this->host}:{$this->port}";
    }

    public function isAvailable()
    {
        return $this->status === 'active' && $this->current_connections < $this->max_connections;
    }
}
