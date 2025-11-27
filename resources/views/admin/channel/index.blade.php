@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('Channels Page Settings') }}</h3>
                </div>

                @if (session('success'))
                    <div class="bg-green-500/10 border border-green-500 text-green-500 px-4 py-3 rounded-lg mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-500/10 border border-red-500 text-red-500 px-4 py-3 rounded-lg mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-500/10 border border-red-500 text-red-500 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Channels Page Content -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800">
                    <form action="{{ route('admin.channel.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="p-6 space-y-6">
                            <!-- Page Heading -->
                            <div>
                                <label for="heading" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    {{ __('Page Heading') }}
                                </label>
                                <input type="text" 
                                       name="heading" 
                                       id="heading"
                                       value="{{ old('heading', $settings->heading) }}"
                                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-theme focus:border-theme dark:focus:border-theme transition-colors"
                                       placeholder="Channels from Every Corner of the World">
                            </div>

                            <!-- Page Description -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    {{ __('Page Description') }}
                                </label>
                                <textarea 
                                    name="description" 
                                    id="description"
                                    rows="4"
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-theme focus:border-theme dark:focus:border-theme transition-colors"
                                    placeholder="Access thousands of live TV channels from around the globe...">{{ old('description', $settings->description) }}</textarea>
                            </div>

                            <!-- Video URL -->
                            <div>
                                <label for="video_url" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    {{ __('Video Embed URL') }}
                                </label>
                                <input type="url" 
                                       name="video_url" 
                                       id="video_url"
                                       value="{{ old('video_url', $settings->video_url) }}"
                                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-theme focus:border-theme dark:focus:border-theme transition-colors"
                                       placeholder="https://player.vimeo.com/video/916781453?h=2ef70cf25f">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ __('Enter the full embed URL from Vimeo, YouTube, or any other video platform') }}
                                </p>
                            </div>

                            <!-- Current Video Preview -->
                            @if($settings->video_url)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        {{ __('Current Video') }}
                                    </label>
                                    <div class="relative bg-gray-100 dark:bg-gray-800/50 rounded-lg overflow-hidden border border-gray-300 dark:border-gray-600 max-w-2xl">
                                        <div class="aspect-video">
                                            <iframe 
                                                src="{{ $settings->video_url }}" 
                                                class="w-full h-full"
                                                frameborder="0" 
                                                allow="autoplay; fullscreen; picture-in-picture" 
                                                allowfullscreen>
                                            </iframe>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Image Upload -->
                            <div>
                                <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    {{ __('Page Image') }}
                                </label>
                                
                                @if($settings->image)
                                    <div class="mb-4">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            {{ __('Current Image') }}
                                        </label>
                                        <div class="relative inline-block">
                                            <img src="{{ asset('storage/' . $settings->image) }}" 
                                                 alt="Channels page image" 
                                                 class="max-w-md rounded-lg border border-gray-300 dark:border-gray-600 shadow-sm">
                                            <div class="mt-2">
                                                <label class="inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" name="remove_image" value="1" class="form-checkbox h-4 w-4 text-red-500 dark:text-red-400 border-gray-300 dark:border-gray-600 rounded focus:ring-2 focus:ring-red-500 dark:bg-gray-800">
                                                    <span class="ml-2 text-sm text-red-500 dark:text-red-400 font-medium">{{ __('Remove current image') }}</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <input class="block w-full text-sm text-gray-900 dark:text-gray-400 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer bg-white dark:bg-gray-800 focus:outline-none file:mr-4 file:py-3 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-medium file:bg-primary-500 file:text-white hover:file:bg-primary-600 file:cursor-pointer transition-colors" type="file" 
                                       name="image" 
                                       id="image"
                                       accept="image/*">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ __('Supported formats: JPG, PNG, GIF, SVG, WebP. Max size: 4MB') }}
                                </p>
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    {{ __('Status') }}
                                </label>
                                <select name="status" 
                                        id="status"
                                        class="w-full md:w-1/2 px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-theme focus:border-theme dark:focus:border-theme transition-colors cursor-pointer">
                                    <option value="active" {{ $settings->status === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                    <option value="inactive" {{ $settings->status === 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                                </select>
                            </div>

                            <!-- Instructions -->
                            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4">
                                <div class="flex flex-col sm:flex-row">
                                    <div class="flex-shrink-0 mb-2 sm:mb-0">
                                        <svg class="h-5 w-5 text-blue-500 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div class="sm:ml-3 flex-1">
                                        <h3 class="text-sm font-medium text-blue-800 dark:text-blue-300 mb-2">{{ __('Content Tips') }}</h3>
                                        <div class="text-sm text-blue-700 dark:text-gray-300">
                                            <ul class="list-disc list-inside space-y-1.5">
                                                <li class="break-words">{{ __('You can display either a video OR an image, or both') }}</li>
                                                <li class="break-words">{{ __('For video embeds, use the embed URL from video platforms (Vimeo, YouTube, etc.)') }}</li>
                                                <li class="break-words text-xs sm:text-sm">{{ __('Example: https://player.vimeo.com/video/916781453?h=2ef70cf25f') }}</li>
                                                <li class="break-words">{{ __('The page will display the video/image along with 6 feature cards') }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-800 flex justify-end">
                            <button type="submit" 
                                    class="text-white px-6 py-2.5 rounded-lg font-medium transition-colors"
                                    style="background-color: var(--theme-color);" 
                                    onmouseover="this.style.backgroundColor='var(--theme-color-hover)'"
                                    onmouseout="this.style.backgroundColor='var(--theme-color)'">
                                {{ __('Save Changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
