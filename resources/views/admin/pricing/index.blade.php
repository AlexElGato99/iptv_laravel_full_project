@extends('layouts.admin')
@section('content')
    @include('partials.theme-colors')
    <div class="container-fluid" x-data="{ activeTab: {{ $tabs->count() > 0 ? $tabs->first()->id : 0 }} }">
        <div class="mb-5 flex flex-col sm:flex-row items-center justify-between gap-3">
            <h1 class="text-xl sm:text-2xl font-semibold text-gray-900 dark:text-white text-center sm:text-left">{{__('Pricing Management')}}</h1>
            <a href="{{route('admin.pricing.tab.create')}}"
               class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 text-white text-sm font-medium rounded-lg transition shadow-sm hover:shadow-md"
               style="background-color: var(--theme-color);" onmouseover="this.style.backgroundColor='var(--theme-color-hover)'" onmouseout="this.style.backgroundColor='var(--theme-color)'">
                <x-ui.icon name="plus" class="w-5 h-5 mr-2"/>
                {{__('Add Device Tab')}}
            </a>
        </div>

        @if(session('success'))
            <div class="mb-5 p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($tabs->count() > 0)
            <!-- Tab Navigation -->
            <div class="mb-6 flex flex-wrap justify-center sm:justify-start gap-3">
                @foreach($tabs as $tab)
                    <button @click="activeTab = {{ $tab->id }}"
                            :class="activeTab === {{ $tab->id }} ? 'text-white shadow-lg border-2' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:shadow-md border-2'"
                            :style="activeTab === {{ $tab->id }} ? 'background-color: var(--theme-color); border-color: var(--theme-color); box-shadow: 0 10px 15px -3px rgb(var(--theme-color-rgb) / 0.3), 0 4px 6px -4px rgb(var(--theme-color-rgb) / 0.3);' : 'border-color: inherit;'"
                            @mouseenter="if (activeTab !== {{ $tab->id }}) { $el.style.borderColor = 'var(--theme-color)' }"
                            @mouseleave="if (activeTab !== {{ $tab->id }}) { $el.style.borderColor = '' }"
                            class="inline-flex flex-col items-center px-6 py-3 rounded-lg font-medium text-sm transition-all duration-200 w-full sm:w-auto min-w-[140px]">
                        <div class="flex items-center mb-1">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm3.293 1.293a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 01-1.414-1.414L7.586 10 5.293 7.707a1 1 0 010-1.414zM11 12a1 1 0 100 2h3a1 1 0 100-2h-3z"/>
                            </svg>
                            <span class="font-bold text-base">{{ $tab->name }}</span>
                        </div>
                        <span :class="activeTab === {{ $tab->id }} ? 'bg-white/20 text-white' : '{{ $tab->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400' }}'"
                              class="px-3 py-0.5 text-xs font-bold rounded-full">
                            {{ $tab->plans_count }} {{ __('Plans') }}
                        </span>
                    </button>
                @endforeach
            </div>

            <!-- Tab Content -->
            @foreach($tabs as $tab)
                <div x-show="activeTab === {{ $tab->id }}"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform scale-95"
                     x-transition:enter-end="opacity-100 transform scale-100"
                     class="border border-gray-200 bg-white dark:bg-gray-900 dark:border-gray-800 shadow-sm rounded-xl overflow-hidden">
                    
                    <!-- Tab Header -->
                    <div class="bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 sm:p-6">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="text-center sm:text-left">
                                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white mb-1">{{ $tab->name }}</h2>
                                @if($tab->description)
                                    <p class="text-gray-600 dark:text-gray-400 text-sm">{{ $tab->description }}</p>
                                @endif
                                <div class="flex items-center justify-center sm:justify-start mt-4 space-x-2.5 flex-wrap gap-y-2">
                                    <span class="inline-flex items-center text-xs font-medium bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300 px-3 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                                        <svg class="w-3.5 h-3.5 mr-1.5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $tab->device_count }} {{ __('Devices') }}
                                    </span>
                                    <span class="inline-flex items-center text-xs font-medium bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300 px-3 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                                        <svg class="w-3.5 h-3.5 mr-1.5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M3 12v3c0 1.657 3.134 3 7 3s7-1.343 7-3v-3c0 1.657-3.134 3-7 3s-7-1.343-7-3z"/>
                                            <path d="M3 7v3c0 1.657 3.134 3 7 3s7-1.343 7-3V7c0 1.657-3.134 3-7 3S3 8.657 3 7z"/>
                                            <path d="M17 5c0 1.657-3.134 3-7 3S3 6.657 3 5s3.134-3 7-3 7 1.343 7 3z"/>
                                        </svg>
                                        {{ $tab->plans_count }} {{ __('Plans') }}
                                    </span>
                                    <span class="inline-flex items-center text-xs font-semibold px-3 py-1.5 rounded-lg {{ $tab->status === 'active' ? 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800' : 'bg-rose-50 dark:bg-rose-900/20 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-800' }}">
                                        <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $tab->status === 'active' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                        {{ ucfirst($tab->status) }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center justify-center sm:justify-end space-x-2 w-full sm:w-auto">
                                <a href="{{ route('admin.pricing.plan.create', $tab->id) }}"
                                   class="flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2.5 text-white text-sm font-medium rounded-lg transition-colors shadow-sm hover:shadow-md"
                                   style="background-color: var(--theme-color);" onmouseover="this.style.backgroundColor='var(--theme-color-hover)'" onmouseout="this.style.backgroundColor='var(--theme-color)'">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    {{__('Add Plan')}}
                                </a>
                                <a href="{{ route('admin.pricing.tab.edit', $tab->id) }}"
                                   class="inline-flex items-center px-3 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition-colors shadow-sm hover:shadow-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('admin.pricing.tab.destroy', $tab->id) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('{{__('Are you sure? This will delete all plans in this tab.')}}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg transition-colors shadow-sm hover:shadow-md">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Plans Grid -->
                    @if($tab->plans->count() > 0)
                        <div class="p-6 bg-white dark:bg-gray-900">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                                @foreach($tab->plans as $plan)
                                    <div class="relative group border border-gray-200 dark:border-gray-700 rounded-xl p-6 bg-white dark:bg-gray-800 hover:shadow-xl transition-all duration-300 {{ $plan->popular_badge ? 'ring-2 scale-105' : '' }}"
                                         :style="{{ $plan->popular_badge ? '\'border-color: var(--theme-color); box-shadow: 0 20px 25px -5px rgb(var(--theme-color-rgb) / 0.2), 0 8px 10px -6px rgb(var(--theme-color-rgb) / 0.3); --tw-ring-color: rgb(var(--theme-color-rgb) / 0.3);\'' : '\'\'' }}" 
                                         @mouseenter="if (!{{ $plan->popular_badge ? 'true' : 'false' }}) { $el.style.borderColor = 'var(--theme-color)' }"
                                         @mouseleave="if (!{{ $plan->popular_badge ? 'true' : 'false' }}) { $el.style.borderColor = '' }">
                                        @if($plan->popular_badge)
                                            <div class="absolute -top-3 left-1/2 -translate-x-1/2 z-10">
                                                <span class="inline-flex items-center text-white px-4 py-1.5 rounded-full text-xs font-bold uppercase shadow-lg ring-2 ring-white dark:ring-gray-800"
                                                      style="background: linear-gradient(135deg, var(--theme-color), var(--theme-color-hover)); box-shadow: 0 10px 15px -3px rgb(var(--theme-color-rgb) / 0.5), 0 4px 6px -4px rgb(var(--theme-color-rgb) / 0.5);">
                                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                    {{ $plan->popular_badge }}
                                                </span>
                                            </div>
                                        @endif

                                        <div class="text-center mb-5">
                                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3">{{ $plan->name }}</h3>
                                            <div class="mb-2">
                                                <span class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $plan->currency }}{{ number_format($plan->price, 2) }}</span>
                                            </div>
                                            @if($plan->discount_percentage)
                                                <span class="inline-flex items-center bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-xs px-2.5 py-1 rounded-full font-semibold border border-emerald-200 dark:border-emerald-800">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
                                                    </svg>
                                                    {{__('Save')}} {{ $plan->discount_percentage }}%
                                                </span>
                                            @endif
                                        </div>

                                        <div class="space-y-2.5 mb-5 min-h-[160px]">
                                            @foreach($plan->features as $feature)
                                                <div class="flex items-start text-sm text-gray-700 dark:text-gray-300">
                                                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-500 mr-2.5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                    <span class="leading-tight">{{ $feature->feature_text }}</span>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                                            <div class="text-xs mb-4 space-y-2">
                                                <div class="flex justify-between items-center p-2 bg-gray-50 dark:bg-gray-900/50 rounded-lg">
                                                    <span class="text-gray-600 dark:text-gray-400 font-medium">{{__('Duration')}}</span>
                                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $plan->duration_months }} {{ $plan->duration_months == 1 ? __('month') : __('months') }}</span>
                                                </div>
                                                <div class="flex justify-between items-center p-2 bg-gray-50 dark:bg-gray-900/50 rounded-lg">
                                                    <span class="text-gray-600 dark:text-gray-400 font-medium">{{__('Checkout')}}</span>
                                                    <span class="font-semibold text-gray-900 dark:text-white capitalize inline-flex items-center">
                                                        @if($plan->checkout_type === 'whatsapp')
                                                            <svg class="w-3.5 h-3.5 mr-1 text-green-600 dark:text-green-500" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/>
                                                            </svg>
                                                        @elseif($plan->checkout_type === 'stripe')
                                                            <svg class="w-3.5 h-3.5 mr-1 text-indigo-600 dark:text-indigo-400" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M13.976 9.15c-2.172-.806-3.356-1.426-3.356-2.409 0-.831.683-1.305 1.901-1.305 2.227 0 4.515.858 6.09 1.631l.89-5.494C18.252.975 15.697 0 12.165 0 9.667 0 7.589.654 6.104 1.872 4.56 3.147 3.757 4.992 3.757 7.218c0 4.039 2.467 5.76 6.476 7.219 2.585.92 3.445 1.574 3.445 2.583 0 .98-.84 1.545-2.354 1.545-1.875 0-4.965-.921-6.99-2.109l-.9 5.555C5.175 22.99 8.385 24 11.714 24c2.641 0 4.843-.624 6.328-1.813 1.664-1.305 2.525-3.236 2.525-5.732 0-4.128-2.524-5.851-6.594-7.305h.003z"/>
                                                            </svg>
                                                        @elseif($plan->checkout_type === 'paypal')
                                                            <svg class="w-3.5 h-3.5 mr-1 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944.901C5.026.382 5.474 0 5.998 0h7.46c2.57 0 4.578.543 5.69 1.81 1.01 1.15 1.304 2.42 1.012 4.287-.023.143-.047.288-.077.437-.983 5.05-4.349 6.797-8.647 6.797h-2.19c-.524 0-.968.382-1.05.9l-1.12 7.106zm14.146-14.42a3.35 3.35 0 0 0-.607-.541c-.013.076-.026.175-.041.254-.93 4.778-4.005 7.201-9.138 7.201h-2.19a.563.563 0 0 0-.556.479l-1.187 7.527h-.506l-.24 1.516a.56.56 0 0 0 .554.647h3.882c.46 0 .85-.334.922-.788.06-.26.76-4.852.816-5.09a.932.932 0 0 1 .923-.788h.58c3.76 0 6.705-1.528 7.565-5.946.36-1.847.174-3.388-.777-4.471z"/>
                                                            </svg>
                                                        @elseif($plan->checkout_type === 'transfer')
                                                            <svg class="w-3.5 h-3.5 mr-1 text-gray-600 dark:text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M21 18v1c0 1.1-.9 2-2 2H5c-1.11 0-2-.9-2-2V5c0-1.1.89-2 2-2h14c1.1 0 2 .9 2 2v1h-9c-1.11 0-2 .9-2 2v8c0 1.1.89 2 2 2h9zm-9-2h10V8H12v8zm4-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
                                                            </svg>
                                                        @endif
                                                        {{ $plan->checkout_type }}
                                                    </span>
                                                </div>
                                                <div class="flex justify-between items-center p-2 bg-gray-50 dark:bg-gray-900/50 rounded-lg">
                                                    <span class="text-gray-600 dark:text-gray-400 font-medium">{{__('Status')}}</span>
                                                    <span class="inline-flex items-center font-semibold capitalize text-xs px-2 py-0.5 rounded-md {{ $plan->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800' : 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400 border border-rose-200 dark:border-rose-800' }}">
                                                        <span class="w-1.5 h-1.5 rounded-full mr-1 {{ $plan->status === 'active' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                                        {{ $plan->status }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-2 mt-4">
                                                <a href="{{ route('admin.pricing.plan.edit', $plan->id) }}"
                                                   class="flex-1 inline-flex items-center justify-center px-3 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg transition-colors shadow-sm hover:shadow-md">
                                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                    {{__('Edit')}}
                                                </a>
                                                <form action="{{ route('admin.pricing.plan.destroy', $plan->id) }}" method="POST"
                                                      onsubmit="return confirm('{{__('Are you sure?')}}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex items-center px-3 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg transition-colors shadow-sm hover:shadow-md">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="p-12 text-center bg-white dark:bg-gray-900">
                            <x-ui.icon name="tv" class="w-16 h-16 text-gray-300 dark:text-gray-600 mx-auto mb-4"/>
                            <p class="text-gray-500 dark:text-gray-400 mb-4">{{__('No plans created yet for this device tab.')}}</p>
                            <a href="{{ route('admin.pricing.plan.create', $tab->id) }}"
                               class="inline-flex items-center px-4 py-2 text-white text-sm font-medium rounded-lg transition shadow-sm hover:shadow-md"
                               style="background-color: var(--theme-color);" onmouseover="this.style.backgroundColor='var(--theme-color-hover)'" onmouseout="this.style.backgroundColor='var(--theme-color)'">
                                <x-ui.icon name="plus" class="w-4 h-4 mr-1"/>
                                {{__('Create First Plan')}}
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach
        @else
            <div class="border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm rounded-xl p-12 text-center">
                <x-ui.icon name="dollar" class="w-20 h-20 text-gray-300 dark:text-gray-600 mx-auto mb-4"/>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">{{__('No Device Tabs Yet')}}</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6">{{__('Start by creating your first device tab (e.g., 1 Device, 2 Devices)')}}</p>
                <a href="{{route('admin.pricing.tab.create')}}"
                   class="inline-flex items-center px-6 py-3 text-white font-medium rounded-lg transition shadow-sm hover:shadow-md"
                   style="background-color: var(--theme-color);" onmouseover="this.style.backgroundColor='var(--theme-color-hover)'" onmouseout="this.style.backgroundColor='var(--theme-color)'">
                    <x-ui.icon name="plus" class="w-5 h-5 mr-2"/>
                    {{__('Create Device Tab')}}
                </a>
            </div>
        @endif
    </div>
@endsection
