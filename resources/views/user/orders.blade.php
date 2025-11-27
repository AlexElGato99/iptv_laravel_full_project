@extends('layouts.app')
@section('content')
    <style>
        :root {
            --theme-color: {{ config('settings.theme_color', '#3b82f6') }};
            --theme-color-hover: {{ config('settings.theme_color_hover', '#2563eb') }};
            --theme-color-rgb: {{ config('settings.theme_color_rgb', '59, 130, 246') }};
        }
    </style>
    <div class="pb-6 lg:pb-16">
        @include('user.partials.header')
        <div class="container">
            <h3 class="text-xl font-medium text-gray-700 dark:text-white mb-5">{{__($config['heading'])}}</h3>
            
            @if($payments->count() > 0)
                <div class="grid grid-cols-1 gap-4">
                    @foreach($payments as $payment)
                        @php
                            $metadata = json_decode($payment->coupons, true) ?? [];
                            $tabName = $payment->plan->tab->name ?? '';
                            $planName = $payment->plan->name ?? 'N/A';
                            $fullPlanName = $tabName ? $tabName . ' - ' . $planName : $planName;
                            $durationMonths = str_replace('_months', '', $payment->interval);
                        @endphp
                        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6 hover:shadow-lg transition-shadow duration-200">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                <!-- Order Info -->
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $fullPlanName }}</h4>
                                        @if($payment->status === 'completed')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">
                                                {{__('Completed')}}
                                            </span>
                                        @elseif($payment->status === 'pending')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">
                                                {{__('Pending')}}
                                            </span>
                                        @elseif($payment->status === 'failed')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                                {{__('Failed')}}
                                            </span>
                                        @elseif($payment->status === 'refunded')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                                                {{__('Refunded')}}
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-3 text-sm">
                                        <div>
                                            <span class="text-gray-500 dark:text-gray-400">{{__('Reference:')}}</span>
                                            <div class="flex items-center gap-2">
                                                <p class="font-mono text-gray-900 dark:text-white cursor-pointer hover:text-theme transition-colors" 
                                                   onclick="navigator.clipboard.writeText('{{ $payment->payment_id }}').then(() => { const el = this.nextElementSibling; el.classList.remove('hidden'); setTimeout(() => el.classList.add('hidden'), 2000); })" 
                                                   title="{{ $payment->payment_id }}">
                                                    {{ strlen($payment->payment_id) > 6 ? substr($payment->payment_id, 0, 6) . '...' : $payment->payment_id }}
                                                </p>
                                                <span class="hidden text-xs text-green-600 dark:text-green-400">✓ {{__('Copied')}}</span>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="text-gray-500 dark:text-gray-400">{{__('Date:')}}</span>
                                            <p class="text-gray-900 dark:text-white">{{ $payment->created_at->format('M d, Y') }}</p>
                                        </div>
                                        <div>
                                            <span class="text-gray-500 dark:text-gray-400">{{__('Duration:')}}</span>
                                            <p class="text-gray-900 dark:text-white">{{ $durationMonths }} {{ __('Months') }}</p>
                                        </div>
                                        <div>
                                            <span class="text-gray-500 dark:text-gray-400">{{__('Payment Method:')}}</span>
                                            <p class="text-gray-900 dark:text-white capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Amount & Action -->
                                <div class="flex flex-col items-end gap-3 lg:border-l lg:border-gray-200 dark:border-gray-800 lg:pl-6">
                                    <div class="text-right">
                                        <div class="text-2xl font-bold text-gray-900 dark:text-white">
                                            {{ $payment->currency }}{{ number_format($payment->amount, 2) }}
                                        </div>
                                    </div>
                                    <a href="{{ route('pricing.checkout.success', $payment->id) }}" 
                                       class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium text-white transition-all duration-200"
                                       style="background-color: var(--theme-color);"
                                       onmouseover="this.style.backgroundColor='var(--theme-color-hover)';"
                                       onmouseout="this.style.backgroundColor='var(--theme-color)';">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        {{__('View Details')}}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="mt-6">
                    {{ $payments->links('partials.pagination') }}
                </div>
            @else
                <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-12 text-center">
                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">{{__('No orders yet')}}</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">{{__("You haven't made any orders yet")}}</p>
                    <a href="{{ route('pricing') }}" 
                       class="inline-flex items-center px-6 py-3 rounded-lg text-sm font-medium text-white transition-all duration-200"
                       style="background-color: var(--theme-color);"
                       onmouseover="this.style.backgroundColor='var(--theme-color-hover)';"
                       onmouseout="this.style.backgroundColor='var(--theme-color)';">
                        {{__('View Pricing Plans')}}
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
