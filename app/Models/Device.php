<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'device_name',
        'device_type',
        'device_id',
        'ip_address',
        'user_agent',
        'last_active_at',
        'status',
    ];

    protected $casts = [
        'last_active_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function updateActivity()
    {
        $this->update([
            'last_active_at' => now(),
            'ip_address' => request()->ip(),
        ]);
    }

    public function isActive()
    {
        return $this->status === 'active' && 
               $this->last_active_at && 
               $this->last_active_at->gt(now()->subMinutes(5));
    }
}
