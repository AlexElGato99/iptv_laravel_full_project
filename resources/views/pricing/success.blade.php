@extends('layouts.app')
@section('content')
    <style>
        :root {
            --theme-color: {{ config('settings.theme_color', '#3b82f6') }};
            --theme-color-hover: {{ config('settings.theme_color_hover', '#2563eb') }};
            --theme-color-rgb: {{ config('settings.theme_color_rgb', '59, 130, 246') }};
        }
    </style>
    <div class="bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 py-16 min-h-screen flex items-center">
        <div class="container mx-auto px-4 max-w-3xl">
            <div class="bg-gray-800/50 backdrop-blur-sm rounded-3xl border-2 border-gray-700 p-12 text-center">
                <!-- Success Icon -->
                <div class="mb-8">
                    <div class="w-24 h-24 mx-auto rounded-full flex items-center justify-center" style="background-color: rgb(var(--theme-color-rgb) / 0.1);">
                        <svg class="w-12 h-12" style="color: var(--theme-color);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>

                <h1 class="text-4xl font-extrabold text-white mb-4">
                    {{__('Payment Successful!')}}
                </h1>
                
                @if($paymentRecord)
                    <p class="text-xl text-gray-300 mb-2">
                        {{__('Thank you for your order')}}
                    </p>
                    <p class="text-gray-400 mb-4">
                        {{__("Reference:")}}
                    </p>
                    <div class="inline-block px-6 py-3 bg-gray-900/70 border-2 border-gray-700 rounded-xl mb-2 cursor-pointer hover:border-gray-600 transition-colors"
                         onclick="navigator.clipboard.writeText('{{ $paymentRecord->payment_id }}').then(() => { document.getElementById('copy-success').classList.remove('hidden'); setTimeout(() => document.getElementById('copy-success').classList.add('hidden'), 2000); })" 
                         title="{{ $paymentRecord->payment_id }}">
                        <p class="font-mono text-lg" style="color: var(--theme-color);">{{ strlen($paymentRecord->payment_id) > 8 ? substr($paymentRecord->payment_id, 0, 8) . '...' : $paymentRecord->payment_id }}</p>
                    </div>
                    <p id="copy-success" class="hidden text-sm text-green-400 mb-8">✓ {{__('Copied to clipboard')}}</p>
                    <p class="text-xs text-gray-500 mb-8">{{__('Click to copy full reference')}}</p>
                @else
                    <p class="text-xl text-gray-300 mb-8">
                        {{__('Your payment has been processed successfully')}}
                    </p>
                @endif

                <!-- Payment Status -->
                <div class="bg-gray-900/50 rounded-2xl p-6 mb-8">
                    <div class="space-y-4">
                        @if($paymentRecord)
                            @if($paymentRecord->status === 'pending')
                                <div class="flex items-start space-x-3">
                                    <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                    <div class="text-left">
                                        <p class="text-white font-semibold mb-2">
                                            @if($paymentRecord->payment_method === 'bank_transfer')
                                                {{__('Transfer Verification Pending')}}
                                            @elseif($paymentRecord->payment_method === 'paypal')
                                                {{__('PayPal Payment Pending')}}
                                            @else
                                                {{__('Payment Verification Pending')}}
                                            @endif
                                        </p>
                                        <p class="text-gray-400 text-sm">
                                            @if($paymentRecord->payment_method === 'bank_transfer')
                                                {{__('We are verifying your bank transfer. This usually takes 24-48 hours. You will receive an email confirmation once verified.')}}
                                            @elseif($paymentRecord->payment_method === 'paypal')
                                                {{__('Your PayPal payment is being processed. You will receive an email confirmation once the payment is verified.')}}
                                            @else
                                                {{__('Your payment is being verified. You will receive an email confirmation shortly.')}}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            @elseif($paymentRecord->status === 'completed')
                                <div class="flex items-center justify-center space-x-3">
                                    <svg class="w-6 h-6 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <p class="text-white font-semibold">{{__('Your subscription is now active')}}</p>
                                </div>
                            @endif

                            @php
                                $metadata = json_decode($paymentRecord->coupons, true) ?? [];
                                $tabName = $paymentRecord->plan->tab->name ?? '';
                                $planName = $paymentRecord->plan->name ?? 'N/A';
                                $fullPlanName = $tabName ? $tabName . ' - ' . $planName : $planName;
                                $durationMonths = str_replace('_months', '', $paymentRecord->interval);
                            @endphp
                            <div class="mt-6 pt-6 border-t border-gray-700">
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div class="text-gray-400 text-left">{{__('Plan')}}</div>
                                    <div class="text-white font-semibold text-right">{{ $fullPlanName }}</div>
                                    
                                    <div class="text-gray-400 text-left">{{__('Duration')}}</div>
                                    <div class="text-white font-semibold text-right">{{ $durationMonths }} {{ __('Months') }}</div>
                                    
                                    <div class="text-gray-400 text-left">{{__('Amount')}}</div>
                                    <div class="text-white font-semibold text-right">{{ $paymentRecord->currency }}{{ number_format($paymentRecord->amount, 2) }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('index') }}"
                       class="inline-flex items-center justify-center px-8 py-4 rounded-xl font-bold text-lg text-white transition-all duration-500 transform hover:scale-105 shadow-2xl"
                       style="background-color: var(--theme-color); box-shadow: 0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.6);"
                       onmouseover="this.style.backgroundColor='var(--theme-color-hover)';this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.8)';"
                       onmouseout="this.style.backgroundColor='var(--theme-color)';this.style.boxShadow='0 25px 50px -12px rgb(var(--theme-color-rgb) / 0.6)';">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        {{__('Go to Homepage')}}
                    </a>
                    
                    @auth
                    <a href="{{ route('subscription.billing') }}"
                       class="inline-flex items-center justify-center px-8 py-4 rounded-xl font-bold text-lg bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-600 hover:to-gray-700 text-white shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        {{__('View Billing')}}
                    </a>
                    @endauth
                </div>

                <!-- Support Info -->
                @if(config('settings.whatsapp_number'))
                <div class="mt-12 pt-8 border-t border-gray-700">
                    <p class="text-gray-400 text-sm mb-4" style="margin-top: 1rem;">{{__('Need help? Contact our support')}}</p>
                    <a href="https://wa.me/{{ config('settings.whatsapp_number') }}" target="_blank"
                       class="inline-flex items-center justify-center px-6 py-3 rounded-xl font-semibold text-white transition-all duration-300 transform hover:scale-105 shadow-lg"
                       style="background: linear-gradient(135deg, #25D366, #128C7E);"
                       onmouseover="this.style.boxShadow='0 10px 25px rgba(37, 211, 102, 0.4)';"
                       onmouseout="this.style.boxShadow='0 4px 6px rgba(0, 0, 0, 0.1)';">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/>
                        </svg>
                        {{__('WhatsApp Support')}}
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection