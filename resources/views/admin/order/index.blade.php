@extends('layouts.admin')
@section('content')
    <div class="container-fluid px-4 sm:px-6 lg:px-8 py-4 w-full max-w-9xl mx-auto">
        <!-- Page header -->
        <div class="sm:flex sm:justify-between sm:items-center mb-4">
            <div class="mb-3 sm:mb-0">
                <h1 class="text-xl md:text-2xl text-gray-800 dark:text-gray-100 font-bold">{{$config['heading']}}</h1>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-gray-900 shadow-sm border border-gray-200 dark:border-gray-800 rounded-lg p-4 mb-4">
            <form method="GET" action="{{ route('admin.order.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">{{__('Search')}}</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="{{__('Reference or Email')}}"
                           class="w-full px-3 py-1.5 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">{{__('Status')}}</label>
                    <select name="status" class="w-full px-3 py-1.5 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                        <option value="">{{__('All Statuses')}}</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{__('Pending')}}</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{__('Completed')}}</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>{{__('Failed')}}</option>
                        <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>{{__('Refunded')}}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">{{__('Payment Method')}}</label>
                    <select name="payment_method" class="w-full px-3 py-1.5 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                        <option value="">{{__('All Methods')}}</option>
                        <option value="stripe" {{ request('payment_method') == 'stripe' ? 'selected' : '' }}>{{__('Stripe')}}</option>
                        <option value="paypal" {{ request('payment_method') == 'paypal' ? 'selected' : '' }}>{{__('PayPal')}}</option>
                        <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>{{__('Bank Transfer')}}</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-1.5 text-sm bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition-colors">
                        {{__('Filter')}}
                    </button>
                </div>
            </form>
        </div>

        <!-- Orders Table -->
        <div class="bg-white dark:bg-gray-900 shadow-sm border border-gray-200 dark:border-gray-800 rounded-lg overflow-hidden">
            <!-- Desktop Table View -->
            <div class="hidden md:!block overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">{{__('Customer')}}</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">{{__('Plan')}}</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">{{__('Amount')}}</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">{{__('Method')}}</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">{{__('Status')}}</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">{{__('Date')}}</th>
                            <th class="px-4 py-2.5 text-right text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">{{__('Actions')}}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse($payments as $payment)
                            @php
                                $metadata = json_decode($payment->coupons, true) ?? [];
                                $tabName = $payment->plan->tab->name ?? '';
                                $planName = $payment->plan->name ?? 'N/A';
                                $fullPlanName = $tabName ? $tabName . ' - ' . $planName : $planName;
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors duration-200">
                                <td class="px-4 py-2.5">
                                    <div>
                                        <div class="text-xs font-medium text-gray-900 dark:text-white">{{ $metadata['customer_name'] ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $metadata['customer_email'] ?? '' }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-2.5 whitespace-nowrap">
                                    <span class="text-xs text-gray-900 dark:text-white">{{ $fullPlanName }}</span>
                                </td>
                                <td class="px-4 py-2.5 whitespace-nowrap">
                                    <span class="text-xs font-semibold text-gray-900 dark:text-white">{{ $payment->currency }}{{ number_format($payment->amount, 2) }}</span>
                                </td>
                                <td class="px-4 py-2.5 whitespace-nowrap">
                                    @if($payment->payment_method === 'stripe')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
                                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M13.976 9.15c-2.172-.806-3.356-1.426-3.356-2.409 0-.831.683-1.305 1.901-1.305 2.227 0 4.515.858 6.09 1.631l.89-5.494C18.252.975 15.697 0 12.165 0 9.667 0 7.589.654 6.104 1.872 4.56 3.147 3.757 4.992 3.757 7.218c0 4.039 2.467 5.76 6.476 7.219 2.585.92 3.445 1.574 3.445 2.583 0 .98-.84 1.545-2.354 1.545-1.875 0-4.965-.921-6.99-2.109l-.9 5.555C5.175 22.99 8.385 24 11.714 24c2.641 0 4.843-.624 6.328-1.813 1.664-1.305 2.525-3.236 2.525-5.732 0-4.128-2.524-5.851-6.594-7.305h.003z"/>
                                            </svg>
                                            Stripe
                                        </span>
                                    @elseif($payment->payment_method === 'paypal')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
                                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.474 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05.9l-1.12 7.106zm14.146-14.42a3.35 3.35 0 0 0-.607-.541c-.013.076-.026.175-.041.254-.93 4.778-4.005 7.201-9.138 7.201h-2.19a.563.563 0 0 0-.556.479l-1.187 7.527h-.506l-1.12 7.106h4.605l1.187-7.527c.082-.518.526-.9 1.05-.9h2.19c4.292 0 7.658-1.747 8.647-6.797.03-.149.054-.294.077-.437.195-1.242.08-2.25-.411-3.365z"/>
                                            </svg>
                                            PayPal
                                        </span>
                                    @elseif($payment->payment_method === 'bank_transfer')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400">
                                            Bank
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 whitespace-nowrap">
                                    @if($payment->status === 'completed')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">
                                            {{__('Completed')}}
                                        </span>
                                    @elseif($payment->status === 'pending')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">
                                            {{__('Pending')}}
                                        </span>
                                    @elseif($payment->status === 'failed')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                            {{__('Failed')}}
                                        </span>
                                    @elseif($payment->status === 'refunded')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                                            {{__('Refunded')}}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 whitespace-nowrap text-xs text-gray-500 dark:text-gray-400">
                                    {{ $payment->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-4 py-2.5 whitespace-nowrap text-right text-xs font-medium">
                                    <a href="{{ route('admin.order.show', $payment->id) }}" 
                                       class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium transition-all duration-200"
                                       style="color: var(--theme-color); background-color: rgb(var(--theme-color-rgb) / 0.1);"
                                       onmouseover="this.style.backgroundColor='rgb(var(--theme-color-rgb) / 0.2)';"
                                       onmouseout="this.style.backgroundColor='rgb(var(--theme-color-rgb) / 0.1)';">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        {{__('View')}}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center">
                                    <div class="text-gray-400 dark:text-gray-500">
                                        <svg class="w-10 h-10 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <p class="text-sm font-medium">{{__('No orders found')}}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View -->
            <div class="md:!hidden divide-y divide-gray-200 dark:divide-gray-800">
                @forelse($payments as $payment)
                    @php
                        $metadata = json_decode($payment->coupons, true) ?? [];
                        $tabName = $payment->plan->tab->name ?? '';
                        $planName = $payment->plan->name ?? 'N/A';
                        $fullPlanName = $tabName ? $tabName . ' - ' . $planName : $planName;
                    @endphp
                    <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                        <!-- Customer Name -->
                        <div class="mb-3">
                            <div class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $metadata['customer_name'] ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 truncate mt-0.5">{{ $metadata['customer_email'] ?? '' }}</div>
                        </div>

                        <!-- Amount & Date -->
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <div class="text-sm font-bold text-gray-900 dark:text-white">{{ $payment->currency }}{{ number_format($payment->amount, 2) }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $payment->created_at->format('M d, Y') }}</div>
                            </div>
                            <a href="{{ route('admin.order.show', $payment->id) }}" 
                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium transition-all duration-200 bg-theme text-white"
                               onmouseover="this.style.opacity='0.9';"
                               onmouseout="this.style.opacity='1';">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                {{__('View')}}
                            </a>
                        </div>

                        <!-- Status (centered at bottom) -->
                        <div class="flex justify-center pt-3 border-t border-gray-200 dark:border-gray-700">
                            @if($payment->status === 'completed')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">
                                    {{__('Completed')}}
                                </span>
                            @elseif($payment->status === 'pending')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">
                                    {{__('Pending')}}
                                </span>
                            @elseif($payment->status === 'failed')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                    {{__('Failed')}}
                                </span>
                            @elseif($payment->status === 'refunded')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                                    {{__('Refunded')}}
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-8 text-center">
                        <div class="text-gray-400 dark:text-gray-500">
                            <svg class="w-10 h-10 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="text-sm font-medium">{{__('No orders found')}}</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($payments->hasPages())
                <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-800">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
