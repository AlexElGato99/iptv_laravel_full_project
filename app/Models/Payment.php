<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_id',
        'payment_id',
        'payment_method',
        'amount',
        'currency',
        'interval',
        'status',
        'coupons',
        'taxes',
    ];

    protected $casts = [
        'coupons' => 'array',
        'taxes' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    public function plan()
    {
        return $this->belongsTo('App\Models\PricingPlan', 'plan_id')->withDefault();
    }
}
