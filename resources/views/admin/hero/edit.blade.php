@extends('layouts.admin')
@section('content')
    <div class="container max-w-4xl mx-auto w-full">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{__('Edit Hero Slide')}}</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">{{__('Update hero slide content and settings')}}</p>
        </div>

        <form method="post" action="{{ route('admin.hero.update', $heroSlide) }}" enctype="multipart/form-data"
              class="border border-gray-200 bg-white dark:bg-gray-900 dark:border-gray-800 shadow-sm rounded-xl p-6">
            @csrf

            <div class="mb-5">
                <x-form.label for="title" :value="__('Slide Title')" required/>
                <x-form.input type="text" name="title" placeholder="{{__('e.g., Premium IPTV Subscription')}}"
                              value="{{ old('title', $heroSlide->title) }}" required/>
                <x-form.error :messages="$errors->get('title')" class="mt-2"/>
            </div>

            <div class="mb-5">
                <x-form.label for="description" :value="__('Description')" required/>
                <x-form.textarea name="description" rows="3"
                                 placeholder="{{__('Brief description for this slide')}}">{{ old('description', $heroSlide->description) }}</x-form.textarea>
                <x-form.error :messages="$errors->get('description')" class="mt-2"/>
            </div>

            <div class="mb-5">
                @if($heroSlide->image)
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Current Image')}}</label>
                        <img src="{{ asset('storage/' . $heroSlide->image) }}" 
                             alt="{{ $heroSlide->title }}"
                             class="w-full max-w-md rounded-lg border border-gray-200 dark:border-gray-700">
                    </div>
                @endif
                
                <x-form.label for="image" :value="__('Background Image')"/>
                <x-form.input type="file" name="image" accept="image/*"/>
                <x-form.error :messages="$errors->get('image')" class="mt-2"/>
                <div class="text-gray-400 dark:text-gray-400 text-xs mt-2">
                    {{__('Optional. Upload new image to replace current one. Max 2MB.')}}
                </div>
            </div>

            <div class="mb-5">
                <x-form.label for="gradient" :value="__('Gradient Background')" required/>
                <x-form.select name="gradient">
                    <option value="from-blue-900 via-purple-900 to-gray-950" {{ old('gradient', $heroSlide->gradient) == 'from-blue-900 via-purple-900 to-gray-950' ? 'selected' : '' }}>{{__('Blue to Purple')}}</option>
                    <option value="from-violet-900 via-indigo-900 to-gray-950" {{ old('gradient', $heroSlide->gradient) == 'from-violet-900 via-indigo-900 to-gray-950' ? 'selected' : '' }}>{{__('Violet to Indigo')}}</option>
                    <option value="from-purple-900 via-pink-900 to-gray-950" {{ old('gradient', $heroSlide->gradient) == 'from-purple-900 via-pink-900 to-gray-950' ? 'selected' : '' }}>{{__('Purple to Pink')}}</option>
                    <option value="from-emerald-900 via-teal-900 to-gray-950" {{ old('gradient', $heroSlide->gradient) == 'from-emerald-900 via-teal-900 to-gray-950' ? 'selected' : '' }}>{{__('Emerald to Teal')}}</option>
                    <option value="from-orange-900 via-red-900 to-gray-950" {{ old('gradient', $heroSlide->gradient) == 'from-orange-900 via-red-900 to-gray-950' ? 'selected' : '' }}>{{__('Orange to Red')}}</option>
                </x-form.select>
                <x-form.error :messages="$errors->get('gradient')" class="mt-2"/>
                <div class="text-gray-400 dark:text-gray-400 text-xs mt-2">
                    {{__('Used when no image is uploaded or as overlay')}}
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
                <div>
                    <x-form.label for="button_text" :value="__('Primary Button Text')" required/>
                    <x-form.input type="text" name="button_text" placeholder="{{__('e.g., Buy Now')}}"
                                  value="{{ old('button_text', $heroSlide->button_text) }}" required/>
                    <x-form.error :messages="$errors->get('button_text')" class="mt-2"/>
                </div>

                <div>
                    <x-form.label for="button_url" :value="__('Primary Button URL')" required/>
                    <x-form.input type="text" name="button_url" placeholder="{{__('e.g., /pricing')}}"
                                  value="{{ old('button_url', $heroSlide->button_url) }}" required/>
                    <x-form.error :messages="$errors->get('button_url')" class="mt-2"/>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
                <div>
                    <x-form.label for="secondary_button_text" :value="__('Secondary Button Text')" required/>
                    <x-form.input type="text" name="secondary_button_text" placeholder="{{__('e.g., Free Trial')}}"
                                  value="{{ old('secondary_button_text', $heroSlide->secondary_button_text) }}" required/>
                    <x-form.error :messages="$errors->get('secondary_button_text')" class="mt-2"/>
                </div>

                <div>
                    <x-form.label for="secondary_button_url" :value="__('Secondary Button URL')" required/>
                    <x-form.input type="text" name="secondary_button_url" placeholder="{{__('e.g., /register')}}"
                                  value="{{ old('secondary_button_url', $heroSlide->secondary_button_url) }}" required/>
                    <x-form.error :messages="$errors->get('secondary_button_url')" class="mt-2"/>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
                <div>
                    <x-form.label for="sorting" :value="__('Sort Order')"/>
                    <x-form.input type="number" name="sorting" value="{{ old('sorting', $heroSlide->sorting) }}"/>
                    <x-form.error :messages="$errors->get('sorting')" class="mt-2"/>
                    <div class="text-gray-400 dark:text-gray-400 text-xs mt-1">
                        {{__('Lower numbers appear first')}}
                    </div>
                </div>

                <div>
                    <x-form.label for="status" :value="__('Status')" required/>
                    <x-form.select name="status">
                        <option value="active" {{ old('status', $heroSlide->status) === 'active' ? 'selected' : '' }}>{{__('Active')}}</option>
                        <option value="inactive" {{ old('status', $heroSlide->status) === 'inactive' ? 'selected' : '' }}>{{__('Inactive')}}</option>
                    </x-form.select>
                    <x-form.error :messages="$errors->get('status')" class="mt-2"/>
                </div>
            </div>

            <div class="flex items-center justify-between pt-5 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('admin.hero.index') }}"
                   class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                    {{__('Cancel')}}
                </a>
                <x-form.primary>
                    <x-ui.icon name="check" class="w-5 h-5 mr-2"/>
                    {{__('Update Slide')}}
                </x-form.primary>
            </div>
        </form>
    </div>
@endsection
