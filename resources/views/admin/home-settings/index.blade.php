@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('Home Page Settings') }}</h3>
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

                <!-- Section Titles and Status -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 mb-6">
                    <form action="{{ route('admin.home-settings.update-titles') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="p-6 space-y-6">
                            <!-- Section Titles -->
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Section Titles') }}</h4>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="featured_channels_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            {{ __('Featured Channels Title') }}
                                        </label>
                                        <input type="text" 
                                               name="featured_channels_title" 
                                               id="featured_channels_title"
                                               value="{{ old('featured_channels_title', $settings->featured_channels_title) }}"
                                               class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500"
                                               required>
                                    </div>

                                    <div>
                                        <label for="popular_categories_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            {{ __('Popular Categories Title') }}
                                        </label>
                                        <input type="text" 
                                               name="popular_categories_title" 
                                               id="popular_categories_title"
                                               value="{{ old('popular_categories_title', $settings->popular_categories_title) }}"
                                               class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500"
                                               required>
                                    </div>

                                    <div>
                                        <label for="pricing_section_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            {{ __('Pricing Section Title') }}
                                        </label>
                                        <input type="text" 
                                               name="pricing_section_title" 
                                               id="pricing_section_title"
                                               value="{{ old('pricing_section_title', $settings->pricing_section_title) }}"
                                               class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500"
                                               required>
                                    </div>
                                </div>
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    {{ __('Status') }}
                                </label>
                                <select name="status" 
                                        id="status"
                                        class="w-full md:w-1/2 px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                    <option value="active" {{ $settings->status === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                    <option value="inactive" {{ $settings->status === 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-800 flex justify-end">
                            <button type="submit" 
                                    class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">
                                {{ __('Save Titles & Status') }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Featured Channels Logo Slider -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 mb-6">
                    <form action="{{ route('admin.home-settings.update-featured-slider') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="p-6">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Featured Channels Logo Slider') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                {{ __('Upload logos that will continuously scroll from right to left below Featured Channels section.') }}
                            </p>

                            <!-- Current Images -->
                            @if($settings->featured_channels_slider && count($settings->featured_channels_slider) > 0)
                                <div class="mb-6">
                                    <h5 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">{{ __('Current Images') }} ({{ count($settings->featured_channels_slider) }})</h5>
                                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                                        @foreach($settings->featured_channels_slider as $image)
                                            <div class="relative group">
                                                <img src="{{ asset('storage/' . $image) }}" 
                                                     alt="Logo" 
                                                     class="w-full h-24 object-contain bg-gray-100 dark:bg-gray-800 rounded-lg border border-gray-300 dark:border-gray-700">
                                                <form action="{{ route('admin.home-settings.delete-image') }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="image_path" value="{{ $image }}">
                                                    <input type="hidden" name="slider_type" value="featured_channels">
                                                    <button type="submit" 
                                                            onclick="return confirm('{{ __('Delete this image?') }}')"
                                                            class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full p-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Upload New Images -->
                            <div>
                                <label for="featured_slider_images" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    {{ __('Add New Images') }}
                                </label>
                                <input class="block w-full text-sm text-gray-900 dark:text-gray-400 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer bg-white dark:bg-gray-800 focus:outline-none file:mr-4 file:py-3 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-medium file:bg-primary-500 file:text-white hover:file:bg-primary-600 file:cursor-pointer transition-colors" type="file" 
                                       name="images[]" 
                                       id="featured_slider_images"
                                       multiple
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml,image/webp">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ __('Select multiple images (JPEG, PNG, JPG, GIF, SVG, WEBP - Max 2MB each)') }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-800 flex justify-end">
                            <button type="submit" 
                                    class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">
                                {{ __('Save Featured Slider') }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Popular Categories Logo Slider -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 mb-6">
                    <form action="{{ route('admin.home-settings.update-popular-slider') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="p-6">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Popular Categories Logo Slider') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                {{ __('Upload logos that will continuously scroll from right to left below Popular Categories section.') }}
                            </p>

                            <!-- Current Images -->
                            @if($settings->popular_categories_slider && count($settings->popular_categories_slider) > 0)
                                <div class="mb-6">
                                    <h5 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">{{ __('Current Images') }} ({{ count($settings->popular_categories_slider) }})</h5>
                                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                                        @foreach($settings->popular_categories_slider as $image)
                                            <div class="relative group">
                                                <img src="{{ asset('storage/' . $image) }}" 
                                                     alt="Logo" 
                                                     class="w-full h-24 object-contain bg-gray-100 dark:bg-gray-800 rounded-lg border border-gray-300 dark:border-gray-700">
                                                <form action="{{ route('admin.home-settings.delete-image') }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="image_path" value="{{ $image }}">
                                                    <input type="hidden" name="slider_type" value="popular_categories">
                                                    <button type="submit" 
                                                            onclick="return confirm('{{ __('Delete this image?') }}')"
                                                            class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full p-1.5 opacity-0 group-hover:opacity-100 transition-opacity">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Upload New Images -->
                            <div>
                                <label for="popular_slider_images" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    {{ __('Add New Images') }}
                                </label>
                                <input class="block w-full text-sm text-gray-900 dark:text-gray-400 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer bg-white dark:bg-gray-800 focus:outline-none file:mr-4 file:py-3 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-medium file:bg-primary-500 file:text-white hover:file:bg-primary-600 file:cursor-pointer transition-colors" type="file" 
                                       name="images[]" 
                                       id="popular_slider_images"
                                       multiple
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml,image/webp">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ __('Select multiple images (JPEG, PNG, JPG, GIF, SVG, WEBP - Max 2MB each)') }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-800 flex justify-end">
                            <button type="submit" 
                                    class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">
                                {{ __('Save Popular Slider') }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Supported Devices Section -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 mb-6">
                    <form action="{{ route('admin.home-settings.update-devices-section') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="p-6">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Supported Devices Section') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                                {{ __('Configure the supported devices section that appears below the features cards.') }}
                            </p>

                            <div class="space-y-6">
                                <!-- Title -->
                                <div>
                                    <label for="supported_devices_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        {{ __('Section Title') }}
                                    </label>
                                    <input type="text" 
                                           name="supported_devices_title" 
                                           id="supported_devices_title"
                                           value="{{ old('supported_devices_title', $settings->supported_devices_title) }}"
                                           placeholder="{{ __('e.g., Supported Devices') }}"
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>

                                <!-- Description -->
                                <div>
                                    <label for="supported_devices_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        {{ __('Description') }}
                                    </label>
                                    <textarea name="supported_devices_description" 
                                              id="supported_devices_description"
                                              rows="4"
                                              placeholder="{{ __('Enter a description for the supported devices section...') }}"
                                              class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">{{ old('supported_devices_description', $settings->supported_devices_description) }}</textarea>
                                </div>

                                <!-- Current Image -->
                                @if($settings->supported_devices_image)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            {{ __('Current Image') }}
                                        </label>
                                        <div class="relative inline-block">
                                            <img src="{{ asset('storage/' . $settings->supported_devices_image) }}" 
                                                 alt="Devices Section" 
                                                 class="max-w-md h-auto rounded-lg border border-gray-300 dark:border-gray-700">
                                        </div>
                                    </div>
                                @endif

                                <!-- Upload New Image -->
                                <div>
                                    <label for="supported_devices_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        {{ __('Section Image') }} {{ $settings->supported_devices_image ? '(' . __('Replace existing') . ')' : '' }}
                                    </label>
                                    <input class="block w-full text-sm text-gray-900 dark:text-gray-400 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer bg-white dark:bg-gray-800 focus:outline-none file:mr-4 file:py-3 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-medium file:bg-primary-500 file:text-white hover:file:bg-primary-600 file:cursor-pointer transition-colors" type="file" 
                                           name="supported_devices_image" 
                                           id="supported_devices_image"
                                           accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml,image/webp">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        {{ __('JPEG, PNG, JPG, GIF, SVG, WEBP - Max 5MB') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-800 flex justify-end">
                            <button type="submit" 
                                    class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">
                                {{ __('Save Devices Section') }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Channels from Every Corner of the World Section -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 mb-6">
                    <form action="{{ route('admin.home-settings.update-world-channels-section') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="p-6">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Channels from Every Corner of the World Section') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                                {{ __('Configure the world channels section that appears below the supported devices section.') }}
                            </p>

                            <div class="space-y-6">
                                <!-- Title -->
                                <div>
                                    <label for="world_channels_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        {{ __('Section Title') }}
                                    </label>
                                    <input type="text" 
                                           name="world_channels_title" 
                                           id="world_channels_title"
                                           value="{{ old('world_channels_title', $settings->world_channels_title) }}"
                                           placeholder="{{ __('e.g., Channels from Every Corner of the World') }}"
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>

                                <!-- Paragraph -->
                                <div>
                                    <label for="world_channels_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        {{ __('Paragraph') }}
                                    </label>
                                    <textarea name="world_channels_description" 
                                              id="world_channels_description"
                                              rows="4"
                                              placeholder="{{ __('Enter a paragraph describing worldwide channel coverage...') }}"
                                              class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">{{ old('world_channels_description', $settings->world_channels_description) }}</textarea>
                                </div>

                                <!-- Current Image -->
                                @if($settings->world_channels_image)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            {{ __('Current Image') }}
                                        </label>
                                        <div class="relative inline-block">
                                            <img src="{{ asset('storage/' . $settings->world_channels_image) }}" 
                                                 alt="World Channels Section" 
                                                 class="max-w-md h-auto rounded-lg border border-gray-300 dark:border-gray-700">
                                        </div>
                                    </div>
                                @endif

                                <!-- Upload New Image -->
                                <div>
                                    <label for="world_channels_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        {{ __('Section Image') }} {{ $settings->world_channels_image ? '(' . __('Replace existing') . ')' : '' }}
                                    </label>
                                    <input class="block w-full text-sm text-gray-900 dark:text-gray-400 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer bg-white dark:bg-gray-800 focus:outline-none file:mr-4 file:py-3 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-medium file:bg-primary-500 file:text-white hover:file:bg-primary-600 file:cursor-pointer transition-colors" type="file" 
                                           name="world_channels_image" 
                                           id="world_channels_image"
                                           accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml,image/webp">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        {{ __('JPEG, PNG, JPG, GIF, SVG, WEBP - Max 5MB') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-800 flex justify-end">
                            <button type="submit" 
                                    class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">
                                {{ __('Save World Channels Section') }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Frequently Asked Questions Section -->
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 mb-6">
                    <form action="{{ route('admin.home-settings.update-faq-section-heading') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="p-6">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Frequently Asked Questions Section') }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                                {{ __('Configure the FAQ section heading and manage frequently asked questions.') }}
                            </p>

                            <div class="space-y-6">
                                <!-- Section Heading -->
                                <div>
                                    <label for="faq_section_heading" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        {{ __('Section Heading') }}
                                    </label>
                                    <input type="text" 
                                           name="faq_section_heading" 
                                           id="faq_section_heading"
                                           value="{{ old('faq_section_heading', $settings->faq_section_heading) }}"
                                           placeholder="{{ __('e.g., Frequently Asked Questions') }}"
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500">
                                </div>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-800 flex justify-end">
                            <button type="submit" 
                                    class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-2.5 rounded-lg font-medium transition-colors">
                                {{ __('Save FAQ Heading') }}
                            </button>
                        </div>
                    </form>

                    <!-- FAQ Management -->
                    <div class="border-t border-gray-200 dark:border-gray-800">
                        <div class="p-6">
                            <h5 class="text-base font-semibold text-gray-900 dark:text-white mb-4">{{ __('Manage FAQs') }}</h5>
                            
                            <!-- Existing FAQs -->
                            @if($faqs && $faqs->count() > 0)
                                <div class="space-y-3 mb-6" x-data="{editingId: null}">
                                    @foreach($faqs as $faq)
                                        <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                                            <div x-show="editingId !== {{ $faq->id }}">
                                                <div class="flex items-start justify-between mb-2">
                                                    <div class="flex items-center gap-3 flex-1">
                                                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('Order') }}: {{ $faq->order }}</span>
                                                        <span class="px-2 py-1 text-xs rounded-full {{ $faq->status ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-400' }}">
                                                            {{ $faq->status ? __('Active') : __('Inactive') }}
                                                        </span>
                                                    </div>
                                                    <div class="flex gap-2">
                                                        <button @click="editingId = {{ $faq->id }}" type="button" class="text-blue-600 hover:text-blue-700 dark:text-blue-400">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                            </svg>
                                                        </button>
                                                        <form action="{{ route('admin.home-settings.delete-faq', $faq->id) }}" method="POST" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" onclick="return confirm('{{ __('Are you sure you want to delete this FAQ?') }}')" class="text-red-600 hover:text-red-700 dark:text-red-400">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                                <h6 class="font-medium text-gray-900 dark:text-white mb-1">{{ $faq->question }}</h6>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ Str::limit($faq->answer, 150) }}</p>
                                            </div>

                                            <!-- Edit Form -->
                                            <form x-show="editingId === {{ $faq->id }}" x-cloak action="{{ route('admin.home-settings.update-faq', $faq->id) }}" method="POST" class="space-y-3">
                                                @csrf
                                                @method('PUT')
                                                <div>
                                                    <input type="text" name="question" value="{{ $faq->question }}" placeholder="{{ __('Question') }}" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white text-sm" required>
                                                </div>
                                                <div>
                                                    <textarea name="answer" rows="3" placeholder="{{ __('Answer') }}" class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white text-sm" required>{{ $faq->answer }}</textarea>
                                                </div>
                                                <div class="flex items-center gap-4">
                                                    <div class="flex-1">
                                                        <input type="number" name="order" value="{{ $faq->order }}" placeholder="{{ __('Order') }}" class="w-24 px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white text-sm">
                                                    </div>
                                                    <label class="flex items-center gap-2">
                                                        <input type="checkbox" name="status" value="1" {{ $faq->status ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-700 text-primary-600 focus:ring-primary-500">
                                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ __('Active') }}</span>
                                                    </label>
                                                </div>
                                                <div class="flex gap-2">
                                                    <button type="submit" class="bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium">{{ __('Save') }}</button>
                                                    <button type="button" @click="editingId = null" class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 px-4 py-2 rounded-lg text-sm font-medium">{{ __('Cancel') }}</button>
                                                </div>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">{{ __('No FAQs added yet.') }}</p>
                            @endif

                            <!-- Add New FAQ Form -->
                            <form action="{{ route('admin.home-settings.store-faq') }}" method="POST" class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                                @csrf
                                <h6 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">{{ __('Add New FAQ') }}</h6>
                                <div class="space-y-3">
                                    <div>
                                        <input type="text" 
                                               name="question" 
                                               placeholder="{{ __('Enter question...') }}"
                                               class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white text-sm"
                                               required>
                                    </div>
                                    <div>
                                        <textarea name="answer" 
                                                  rows="4"
                                                  placeholder="{{ __('Enter answer...') }}"
                                                  class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white text-sm"
                                                  required></textarea>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <div class="flex-1">
                                            <input type="number" 
                                                   name="order" 
                                                   value="0"
                                                   placeholder="{{ __('Order (0 = first)') }}"
                                                   class="w-32 px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white text-sm">
                                        </div>
                                        <label class="flex items-center gap-2">
                                            <input type="checkbox" name="status" value="1" checked class="rounded border-gray-300 dark:border-gray-700 text-primary-600 focus:ring-primary-500">
                                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ __('Active') }}</span>
                                        </label>
                                    </div>
                                    <button type="submit" class="w-full bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                        {{ __('Add FAQ') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
