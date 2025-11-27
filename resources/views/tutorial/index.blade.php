@extends('layouts.app')
@section('content')

    <div class="container-fluid mt-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-extrabold mb-4 text-theme">
                    {{__('Setup Tutorials')}}
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    {{__('Follow our step-by-step guides to setup IPTV on your device')}}
                </p>
            </div>

            @if($tutorials->count() > 0)
                <!-- Tabs -->
                <div class="mb-8" x-data="{ activeTab: '{{ $tutorials->first()->slug }}' }">
                    <!-- Tab Navigation -->
                    <div class="border-b border-gray-200 dark:border-gray-800 overflow-x-auto scrollbar-none">
                        <nav class="-mb-px flex justify-center space-x-8 px-2" aria-label="Tabs">
                            @foreach($tutorials as $tutorial)
                                <button
                                    @click="activeTab = '{{ $tutorial->slug }}'"
                                    :class="activeTab === '{{ $tutorial->slug }}' ? 'border-theme text-theme' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600'"
                                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200 flex items-center space-x-2">
                                    @if($tutorial->icon_image)
                                        <img src="{{ Storage::url($tutorial->icon_image) }}" alt="{{ $tutorial->name }}" class="w-6 h-6 object-contain" style="filter: brightness(0) invert(1);">
                                    @elseif($tutorial->icon)
                                        <x-ui.icon name="{{ $tutorial->icon }}" class="w-6 h-6" style="color: #ffffff; fill: #ffffff; stroke: #ffffff;" />
                                    @endif
                                    <span>{{ $tutorial->name }}</span>
                                </button>
                            @endforeach
                        </nav>
                    </div>

                    <!-- Tab Content -->
                    <div class="mt-8">
                        @foreach($tutorials as $tutorial)
                            <div
                                x-show="activeTab === '{{ $tutorial->slug }}'"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform translate-y-4"
                                x-transition:enter-end="opacity-100 transform translate-y-0"
                                class="space-y-6">
                                
                                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-800">
                                    <div class="px-6 py-4" style="background: linear-gradient(to right, var(--theme-color), var(--theme-color));">
                                        <h2 class="text-2xl font-bold text-white flex items-center justify-center space-x-3">
                                            @if($tutorial->icon_image)
                                                <img src="{{ Storage::url($tutorial->icon_image) }}" alt="{{ $tutorial->name }}" class="w-8 h-8 object-contain" style="filter: brightness(0) invert(1);">
                                            @elseif($tutorial->icon)
                                                <x-ui.icon name="{{ $tutorial->icon }}" class="w-8 h-8" style="color: #ffffff; fill: #ffffff; stroke: #ffffff;" />
                                            @endif
                                            <span>{{ $tutorial->name }} {{__('Setup Guide')}}</span>
                                        </h2>
                                    </div>

                                    <div class="p-6 space-y-8">
                                        @if($tutorial->steps->count() > 0)
                                            @foreach($tutorial->steps as $step)
                                                <div class="text-center">
                                                    <!-- Step Number -->
                                                    <div class="flex justify-center mb-4">
                                                        <div class="flex items-center justify-center w-12 h-12 rounded-full font-bold text-lg" style="background-color: rgb(var(--theme-color-rgb) / 0.1); color: var(--theme-color);">
                                                            {{ $step->step_number }}
                                                        </div>
                                                    </div>

                                                    <!-- Step Content -->
                                                    <div class="max-w-3xl mx-auto">
                                                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">
                                                            {{ $step->title }}
                                                        </h3>
                                                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed mb-6">
                                                            {{ $step->content }}
                                                        </p>
                                                        @if($step->image)
                                                            <div class="mt-4 rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 max-w-2xl mx-auto">
                                                                <img src="{{ asset('storage/' . $step->image) }}" 
                                                                     alt="{{ $step->title }}" 
                                                                     class="w-full h-auto">
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>

                                                @if(!$loop->last)
                                                    <div class="flex justify-center">
                                                        <div class="w-px border-l-2 border-gray-200 dark:border-gray-700 h-8"></div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @else
                                            <div class="text-center py-12">
                                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                                <p class="text-gray-500 dark:text-gray-400">{{__('No steps available yet')}}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="w-20 h-20 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-2">
                        {{__('No Tutorials Available')}}
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400">
                        {{__('Tutorials are being prepared. Please check back later.')}}
                    </p>
                </div>
            @endif
        </div>
    </div>

@endsection
