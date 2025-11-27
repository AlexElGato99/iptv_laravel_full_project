@extends('layouts.admin')
@section('content')
    <style>
        :root {
            --theme-color: {{ config('settings.theme_color', '#3b82f6') }};
            --theme-color-hover: {{ config('settings.theme_color_hover', '#2563eb') }};
            --theme-color-rgb: {{ config('settings.theme_color_rgb', '59, 130, 246') }};
        }
    </style>

    <div class="container mx-auto px-4 py-6 max-w-5xl">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('admin.order.index') }}" 
               class="inline-flex items-center text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                {{__('Back to Orders')}}
            </a>
        </div>

        <!-- Order Header -->
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-4 sm:p-6 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                <div class="flex-1">
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white mb-2">{{__('Order Details')}}</h1>
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{__('Reference:')}}</p>
                        <span class="font-mono text-sm text-gray-900 dark:text-white cursor-pointer hover:text-theme transition-colors" 
                              onclick="navigator.clipboard.writeText('{{ $payment->payment_id }}').then(() => { document.getElementById('header-copy-success').classList.remove('hidden'); setTimeout(() => document.getElementById('header-copy-success').classList.add('hidden'), 2000); })" 
                              title="{{ $payment->payment_id }}">
                            {{ strlen($payment->payment_id) > 8 ? substr($payment->payment_id, 0, 8) . '...' : $payment->payment_id }}
                        </span>
                        <span id="header-copy-success" class="hidden text-xs text-green-600 dark:text-green-400">✓ {{__('Copied')}}</span>
                    </div>
                </div>
                <div class="flex justify-center sm:justify-end">
                    @if($payment->status === 'completed')
                        <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            {{__('Completed')}}
                        </span>
                    @elseif($payment->status === 'pending')
                        <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            {{__('Pending')}}
                        </span>
                    @elseif($payment->status === 'failed')
                        <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            {{__('Failed')}}
                        </span>
                    @elseif($payment->status === 'refunded')
                        <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                            </svg>
                            {{__('Refunded')}}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Customer Information -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-4 sm:p-6">
                    <h2 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" style="color: var(--theme-color);" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                        {{__('Customer Information')}}
                    </h2>
                    <div class="space-y-3">
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-0 py-2 border-b border-gray-100 dark:border-gray-800">
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{__('Name')}}</span>
                            <span class="text-sm font-medium text-gray-900 dark:text-white break-words">{{ $metadata['customer_name'] ?? 'N/A' }}</span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-0 py-2 border-b border-gray-100 dark:border-gray-800">
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{__('Email')}}</span>
                            <span class="text-sm font-medium text-gray-900 dark:text-white break-all">{{ $metadata['customer_email'] ?? 'N/A' }}</span>
                        </div>
                        @if(isset($metadata['customer_phone']) && $metadata['customer_phone'])
                            <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-0 py-2 border-b border-gray-100 dark:border-gray-800">
                                <span class="text-sm text-gray-500 dark:text-gray-400">{{__('Phone')}}</span>
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $metadata['customer_phone'] }}</span>
                            </div>
                        @endif
                        @if(isset($metadata['country']) && $metadata['country'])
                            <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-0 py-2">
                                <span class="text-sm text-gray-500 dark:text-gray-400">{{__('Country')}}</span>
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $metadata['country'] }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-4 sm:p-6">
                    <h2 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" style="color: var(--theme-color);" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                            <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/>
                        </svg>
                        {{__('Payment Information')}}
                    </h2>
                    <div class="space-y-3">
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-0 py-2 border-b border-gray-100 dark:border-gray-800">
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{__('Payment Method')}}</span>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">
                                @if($payment->payment_method === 'stripe')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-400">
                                        Stripe
                                    </span>
                                @elseif($payment->payment_method === 'paypal')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
                                        PayPal
                                    </span>
                                @elseif($payment->payment_method === 'bank_transfer')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400">
                                        Bank Transfer
                                    </span>
                                @endif
                            </span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-0 py-2 border-b border-gray-100 dark:border-gray-800">
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{__('Amount')}}</span>
                            <span class="font-bold text-base sm:text-lg text-gray-900 dark:text-white">{{ $payment->currency }}{{ number_format($payment->amount, 2) }}</span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-0 py-2 border-b border-gray-100 dark:border-gray-800">
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{__('Date')}}</span>
                            <span class="text-sm font-medium text-gray-900 dark:text-white break-words">{{ $payment->created_at->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-0 py-2">
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{__('Reference')}}</span>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-sm text-gray-900 dark:text-white cursor-pointer hover:text-theme transition-colors" 
                                      onclick="navigator.clipboard.writeText('{{ $payment->payment_id }}').then(() => { document.getElementById('info-copy-success').classList.remove('hidden'); setTimeout(() => document.getElementById('info-copy-success').classList.add('hidden'), 2000); })" 
                                      title="{{ $payment->payment_id }}">
                                    {{ strlen($payment->payment_id) > 8 ? substr($payment->payment_id, 0, 8) . '...' : $payment->payment_id }}
                                </span>
                                <span id="info-copy-success" class="hidden text-xs text-green-600 dark:text-green-400">✓</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Transfer Proof (if bank transfer) -->
                @if($payment->payment_method === 'bank_transfer' && isset($metadata['proof_path']) && $metadata['proof_path'])
                    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-4 sm:p-6">
                        <h2 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2" style="color: var(--theme-color);" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                            </svg>
                            {{__('Transfer Proof')}}
                        </h2>
                        <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                            @php
                                $extension = pathinfo($metadata['proof_path'], PATHINFO_EXTENSION);
                            @endphp
                            @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                <img src="{{ asset('storage/' . $metadata['proof_path']) }}" alt="Transfer Proof" class="max-w-full h-auto rounded-lg">
                            @else
                                <a href="{{ asset('storage/' . $metadata['proof_path']) }}" target="_blank" 
                                   class="inline-flex items-center px-4 py-2 rounded-lg font-medium transition-colors"
                                   style="color: var(--theme-color); background-color: rgb(var(--theme-color-rgb) / 0.1);">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    {{__('Download Transfer Proof')}}
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Plan Details -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-4 sm:p-6">
                    <h2 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2" style="color: var(--theme-color);" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                        </svg>
                        {{__('Subscription Plan')}}
                    </h2>
                    <div class="space-y-3">
                        <div class="text-center py-4 rounded-lg" style="background-color: rgb(var(--theme-color-rgb) / 0.1);">
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">{{__('Plan')}}</p>
                            @php
                                $tabName = $payment->plan->tab->name ?? '';
                                $planName = $payment->plan->name ?? 'N/A';
                                $fullPlanName = $tabName ? $tabName . ' - ' . $planName : $planName;
                            @endphp
                            <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $fullPlanName }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:justify-between gap-1 sm:gap-0 py-2 border-b border-gray-100 dark:border-gray-800">
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{__('Duration')}}</span>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">{{ str_replace('_months', '', $payment->interval) }} {{__('Months')}}</span>
                        </div>
                    </div>
                </div>

                <!-- User Account Status -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-4 sm:p-6 mb-6">
                    <h2 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-4">{{__('User Account')}}</h2>
                    @if($payment->user_id && $payment->user)
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800">
                            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{__('Linked to Account')}}</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">{{ $payment->user->name }} ({{ $payment->user->email }})</p>
                            </div>
                        </div>
                    @else
                        <div class="flex items-start gap-3 p-3 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800">
                            <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{__('Guest Order')}}</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">{{__('This order is not linked to a user account. The subscription cannot be activated automatically.')}}</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">{{__('Customer must create an account or log in during checkout for automatic subscription activation.')}}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Update Status -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-4 sm:p-6">
                    <h2 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-4">{{__('Update Status')}}</h2>
                    <form action="{{ route('admin.order.update-status', $payment->id) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{__('Status')}}
                            </label>
                            <select name="status" id="status" 
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-opacity-50"
                                    style="focus:ring-color: var(--theme-color);">
                                <option value="pending" @if($payment->status === 'pending') selected @endif>{{__('Pending')}}</option>
                                <option value="completed" @if($payment->status === 'completed') selected @endif>{{__('Completed')}}</option>
                                <option value="failed" @if($payment->status === 'failed') selected @endif>{{__('Failed')}}</option>
                                <option value="refunded" @if($payment->status === 'refunded') selected @endif>{{__('Refunded')}}</option>
                            </select>
                        </div>
                        @if(!$payment->user_id || !$payment->user)
                            <div class="mb-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
                                <p class="text-xs text-yellow-800 dark:text-white">
                                    <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                    {{__('Note: Subscription cannot be activated automatically for guest orders.')}}
                                </p>
                            </div>
                        @endif
                        <button type="submit" 
                                class="w-full py-2.5 px-4 rounded-lg font-medium text-white transition-all duration-200"
                                style="background-color: var(--theme-color);"
                                onmouseover="this.style.backgroundColor='var(--theme-color-hover)';"
                                onmouseout="this.style.backgroundColor='var(--theme-color)';">
                            {{__('Update Status')}}
                        </button>
                    </form>
                </div>

                <!-- Quick Actions -->
                @if($payment->user)
                    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-4 sm:p-6">
                        <h2 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-4">{{__('Quick Actions')}}</h2>
                        <div class="space-y-2">
                            <a href="mailto:{{ $metadata['customer_email'] ?? '' }}" 
                               class="flex items-center justify-center w-full py-2 px-4 rounded-lg border-2 border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:border-gray-400 dark:hover:border-gray-600 transition-colors">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                {{__('Email Customer')}}
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
