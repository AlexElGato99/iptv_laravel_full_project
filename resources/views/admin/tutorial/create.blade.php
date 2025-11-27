@extends('layouts.admin')
@section('content')

    <div class="container-fluid">
        <div class="border border-gray-200 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-500 shadow-sm rounded-xl">
            <div class="flex items-center justify-between p-5 sm:p-6 border-b border-gray-200 dark:border-gray-800">
                <div class="">
                    <h3 class="font-semibold text-lg text-gray-800 dark:text-white">
                        {{__('Create Tutorial')}}
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{__('Create a new tutorial tab (e.g., Android, iOS, Windows)')}}
                    </p>
                </div>
                <a href="{{ route('admin.tutorial.index') }}" class="btn-secondary">
                    {{__('Back')}}
                </a>
            </div>

            <form action="{{ route('admin.tutorial.store') }}" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Name')}} *</label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name') }}"
                               class="w-full px-4 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-primary-500 dark:focus:ring-primary-600 focus:border-transparent text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 transition @error('name') border-red-500 @enderror" 
                               placeholder="e.g., Android, iOS, Smart TV"
                               required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            {{__('This will be the tab name (e.g., "Android", "iOS", "Windows")')}}
                        </p>
                    </div>

                    <div>
                        <label for="icon_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Icon Image')}}</label>
                        <input class="block w-full text-sm text-gray-900 dark:text-gray-400 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer bg-white dark:bg-gray-800 focus:outline-none file:mr-4 file:py-3 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-medium file:bg-primary-500 file:text-white hover:file:bg-primary-600 file:cursor-pointer transition-colors" 
                               type="file" 
                               name="icon_image" 
                               id="icon_image" 
                               accept="image/*">
                        @error('icon_image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ __('PNG, JPG, SVG, WEBP - max 2MB') }}</p>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Status')}} *</label>
                        <select name="status" 
                                id="status" 
                                class="w-full px-4 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-primary-500 dark:focus:ring-primary-600 focus:border-transparent text-gray-900 dark:text-gray-100 transition @error('status') border-red-500 @enderror" 
                                required>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>{{__('Active')}}</option>
                            <option value="passive" {{ old('status') == 'passive' ? 'selected' : '' }}>{{__('Passive')}}</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-800">
                    <a href="{{ route('admin.tutorial.index') }}" class="btn-secondary">
                        {{__('Cancel')}}
                    </a>
                    <button type="submit" class="btn-primary">
                        {{__('Create Tutorial')}}
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
