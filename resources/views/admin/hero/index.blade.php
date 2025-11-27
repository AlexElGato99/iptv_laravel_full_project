@extends('layouts.admin')
@section('content')
    <div class="container mx-auto w-full">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{__('Hero Section')}}</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">{{__('Manage homepage slider images and content')}}</p>
            </div>
            <a href="{{ route('admin.hero.create') }}"
               class="inline-flex items-center px-3 py-1.5 md:px-4 md:py-2 rounded-lg text-xs md:text-sm font-medium text-white transition-colors duration-200 bg-theme hover:bg-theme">
                <x-ui.icon name="plus" class="w-4 h-4 md:w-5 md:h-5 mr-1.5 md:mr-2"/>
                {{__('Add New Slide')}}
            </a>
        </div>

        @if($slides->count() > 0)
            <div class="space-y-4">
                @foreach($slides as $slide)
                    <div class="border border-gray-200 bg-white dark:bg-gray-900 dark:border-gray-800 shadow-sm rounded-xl overflow-hidden">
                        <div class="p-6">
                            <div class="flex flex-col lg:flex-row gap-6">
                                <!-- Slide Preview -->
                                <div class="lg:w-1/3">
                                    <div class="aspect-video rounded-lg overflow-hidden bg-gradient-to-br {{ $slide->gradient }}">
                                        @if($slide->image)
                                            <img src="{{ asset('storage/' . $slide->image) }}" 
                                                 alt="{{ $slide->title }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <div class="text-center text-white/80">
                                                    <svg class="w-16 h-16 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                    <p class="text-sm">{{__('Gradient Background')}}</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Slide Info -->
                                <div class="lg:w-2/3 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-start justify-between mb-3">
                                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $slide->title }}</h3>
                                            <div class="flex items-center gap-2">
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $slide->status === 'active' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200' }}">
                                                    {{ ucfirst($slide->status) }}
                                                </span>
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-200">
                                                    {{__('Sort')}}: {{ $slide->sorting }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">{{ $slide->description }}</p>
                                        
                                        <div class="flex flex-wrap gap-2">
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                                </svg>
                                                {{ $slide->button_text }}
                                            </span>
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                                </svg>
                                                {{ $slide->secondary_button_text }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="flex items-center gap-3 mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                                        <a href="{{ route('admin.hero.edit', $slide) }}"
                                           class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg transition">
                                            <x-ui.icon name="pencil" class="w-4 h-4 mr-2"/>
                                            {{__('Edit')}}
                                        </a>
                                        
                                        <form method="post" action="{{ route('admin.hero.destroy', $slide) }}" 
                                              onsubmit="return confirm('{{__('Are you sure you want to delete this slide?')}}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition">
                                                <x-ui.icon name="trash" class="w-4 h-4 mr-2"/>
                                                {{__('Delete')}}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="border border-gray-200 bg-white dark:bg-gray-900 dark:border-gray-800 shadow-sm rounded-xl p-12 text-center">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{__('No Hero Slides')}}</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">{{__('Get started by creating your first hero slide for the homepage.')}}</p>
                <a href="{{ route('admin.hero.create') }}"
                   class="inline-flex items-center px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition">
                    <x-ui.icon name="plus" class="w-5 h-5 mr-2"/>
                    {{__('Add Your First Slide')}}
                </a>
            </div>
        @endif
    </div>
@endsection
