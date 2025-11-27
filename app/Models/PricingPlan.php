<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'pricing_tab_id',
        'name',
        'price',
        'currency',
        'duration_months',
        'discount_percentage',
        'popular_badge',
        'checkout_type',
        'checkout_value',
        'sorting',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
    ];

    public function tab()
    {
        return $this->belongsTo(PricingTab::class, 'pricing_tab_id');
    }

    public function features()
    {
        return $this->hasMany(PricingFeature::class)->orderBy('sorting');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->orderBy('sorting');
    }

    public function scopePopular($query)
    {
        return $query->whereNotNull('popular_badge');
    }

    public function getFormattedPriceAttribute()
    {
        return $this->currency . ' ' . number_format($this->price, 2);
    }

    public function getCheckoutUrlAttribute()
    {
        if ($this->checkout_type === 'whatsapp') {
            $whatsappNumber = config('settings.whatsapp_number');
            if ($whatsappNumber) {
                $message = urlencode("Hi, I'm interested in the {$this->name} plan for {$this->formatted_price}");
                return "https://wa.me/{$whatsappNumber}?text={$message}";
            }
            return '#';
        }
        
        if ($this->checkout_type === 'stripe') {
            // Generate Stripe checkout URL with plan details
            return route('pricing.checkout', ['plan' => $this->id, 'gateway' => 'stripe']);
        }
        
        if ($this->checkout_type === 'paypal') {
            // Generate PayPal checkout URL with plan details
            return route('pricing.checkout', ['plan' => $this->id, 'gateway' => 'paypal']);
        }
        
        if ($this->checkout_type === 'transfer') {
            // Generate Direct Transfer instructions URL
            return route('pricing.checkout', ['plan' => $this->id, 'gateway' => 'transfer']);
        }
        
        return $this->checkout_value;
    }
}
