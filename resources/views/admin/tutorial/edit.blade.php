@extends('layouts.admin')
@section('content')

    <div class="container-fluid" x-data="{ activeStep: null, showAddStep: false, editingStep: null }">
        <!-- Tutorial Info Card -->
        <div class="border border-gray-200 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-500 shadow-sm rounded-xl mb-6">
            <div class="flex items-center justify-between p-5 sm:p-6 border-b border-gray-200 dark:border-gray-800">
                <div class="">
                    <h3 class="font-semibold text-lg text-gray-800 dark:text-white">
                        {{__('Edit Tutorial')}}: {{ $tutorial->name }}
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{__('Update tutorial information and manage steps')}}
                    </p>
                </div>
                <a href="{{ route('admin.tutorial.index') }}" class="btn-secondary">
                    {{__('Back to List')}}
                </a>
            </div>

            @if(session('success'))
                <div class="p-4 m-4 bg-green-100 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-200 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.tutorial.update', $tutorial) }}" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Name')}} *</label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               value="{{ old('name', $tutorial->name) }}"
                               class="w-full px-4 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-primary-500 dark:focus:ring-primary-600 focus:border-transparent text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 transition @error('name') border-red-500 @enderror" 
                               required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Status')}} *</label>
                        <select name="status" 
                                id="status" 
                                class="w-full px-4 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-primary-500 dark:focus:ring-primary-600 focus:border-transparent text-gray-900 dark:text-gray-100 transition @error('status') border-red-500 @enderror" 
                                required>
                            <option value="active" {{ old('status', $tutorial->status) == 'active' ? 'selected' : '' }}>{{__('Active')}}</option>
                            <option value="passive" {{ old('status', $tutorial->status) == 'passive' ? 'selected' : '' }}>{{__('Passive')}}</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="icon_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Icon Image')}}</label>
                    @if($tutorial->icon_image)
                        <div class="mb-3">
                            <img src="{{ Storage::url($tutorial->icon_image) }}" alt="Current Icon" class="h-16 w-16 object-cover rounded-lg border-2 border-gray-200 dark:border-gray-700">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{__('Current icon')}}</p>
                        </div>
                    @endif
                    <input class="block w-full text-sm text-gray-900 dark:text-gray-400 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer bg-white dark:bg-gray-800 focus:outline-none file:mr-4 file:py-3 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-medium file:bg-primary-500 file:text-white hover:file:bg-primary-600 file:cursor-pointer transition-colors" 
                           type="file" 
                           name="icon_image" 
                           id="icon_image" 
                           accept="image/*">
                    @error('icon_image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ __('PNG, JPG, SVG, WEBP - max 2MB (upload to replace)') }}</p>
                </div>

                <div class="flex items-center justify-end mt-6">
                    <button type="submit" class="inline-flex items-center px-6 py-2.5 rounded-lg font-medium text-white transition-colors duration-200 bg-theme hover:bg-theme">
                        {{__('Update Tutorial')}}
                    </button>
                </div>
            </form>
        </div>

        <!-- Steps Management Card -->
        <div class="border border-gray-200 bg-white dark:bg-gray-900 dark:border-gray-800 text-gray-500 shadow-sm rounded-xl">
            <div class="flex items-center justify-between p-5 sm:p-6 border-b border-gray-200 dark:border-gray-800">
                <div class="">
                    <h3 class="font-semibold text-lg text-gray-800 dark:text-white">
                        {{__('Tutorial Steps')}}
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{__('Add and manage setup steps')}}
                    </p>
                </div>
                <button @click="showAddStep = true" type="button" class="inline-flex items-center px-4 py-2 rounded-lg font-medium text-white transition-colors duration-200 bg-theme hover:bg-theme">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{__('Add Step')}}
                </button>
            </div>

            <div class="p-5 sm:p-6">
                <!-- Add Step Form -->
                <div x-show="showAddStep" x-cloak class="mb-6 p-6 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-semibold text-gray-800 dark:text-white">{{__('Add New Step')}}</h4>
                        <button @click="showAddStep = false" type="button" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <form action="{{ route('admin.tutorial.step.store', $tutorial) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="step_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Step Number')}} *</label>
                                    <input type="number" 
                                           name="step_number" 
                                           id="step_number" 
                                           value="{{ $tutorial->steps->max('step_number') + 1 }}"
                                           class="w-full px-4 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-primary-500 dark:focus:ring-primary-600 focus:border-transparent text-gray-900 dark:text-gray-100 transition" 
                                           min="1"
                                           required>
                                </div>
                                <div>
                                    <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Image (Optional)')}}</label>
                                    <input class="block w-full text-sm text-gray-900 dark:text-gray-400 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer bg-white dark:bg-gray-800 focus:outline-none file:mr-4 file:py-3 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-medium file:bg-primary-500 file:text-white hover:file:bg-primary-600 file:cursor-pointer transition-colors" 
                                           type="file" 
                                           name="image" 
                                           id="image" 
                                           accept="image/*">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ __('PNG, JPG, WEBP - max 2MB') }}</p>
                                </div>
                            </div>

                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Step Title')}} *</label>
                                <input type="text" 
                                       name="title" 
                                       id="title" 
                                       class="w-full px-4 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-primary-500 dark:focus:ring-primary-600 focus:border-transparent text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 transition" 
                                       placeholder="e.g., Download the App"
                                       required>
                            </div>

                            <div>
                                <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Step Content')}} *</label>
                                <textarea name="content" 
                                          id="content" 
                                          rows="4"
                                          class="w-full px-4 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-primary-500 dark:focus:ring-primary-600 focus:border-transparent text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 transition resize-none" 
                                          placeholder="Describe the step in detail..."
                                          required></textarea>
                            </div>

                            <div class="flex items-center justify-end space-x-3">
                                <button @click="showAddStep = false" type="button" class="btn-secondary">
                                    {{__('Cancel')}}
                                </button>
                                <button type="submit" class="btn-primary">
                                    {{__('Add Step')}}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Steps List -->
                @if($tutorial->steps->count() > 0)
                    <div class="space-y-4">
                        @foreach($tutorial->steps as $step)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition" x-data="{ editing: false }">
                                <!-- View Mode -->
                                <div x-show="!editing" class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-3 mb-2">
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-200 text-sm font-semibold">
                                                {{ $step->step_number }}
                                            </span>
                                            <h5 class="font-semibold text-gray-800 dark:text-white">{{ $step->title }}</h5>
                                        </div>
                                        <p class="text-sm text-gray-600 dark:text-gray-300 ml-11">{{ $step->content }}</p>
                                        @if($step->image)
                                            <div class="mt-3 ml-11">
                                                <img src="{{ asset('storage/' . $step->image) }}" alt="{{ $step->title }}" class="rounded-lg max-w-xs">
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex items-center space-x-2 ml-4">
                                        <button @click="editing = true" type="button" class="btn-icon btn-secondary">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        <form action="{{ route('admin.tutorial.step.destroy', [$tutorial, $step]) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('{{__('Delete this step?')}}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-danger">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Edit Mode -->
                                <div x-show="editing" x-cloak>
                                    <form action="{{ route('admin.tutorial.step.update', [$tutorial, $step]) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="space-y-4">
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Step Number')}}</label>
                                                    <input type="number" name="step_number" value="{{ $step->step_number }}" class="w-full px-4 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-primary-500 dark:focus:ring-primary-600 focus:border-transparent text-gray-900 dark:text-gray-100 transition" min="1" required>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Image')}}</label>
                                                    @if($step->image)
                                                        <div class="mb-2">
                                                            <img src="{{ asset('storage/' . $step->image) }}" alt="Current Step Image" class="h-20 w-auto object-cover rounded-lg border-2 border-gray-200 dark:border-gray-700">
                                                        </div>
                                                    @endif
                                                    <input class="block w-full text-sm text-gray-900 dark:text-gray-400 border border-gray-300 dark:border-gray-700 rounded-lg cursor-pointer bg-white dark:bg-gray-800 focus:outline-none file:mr-4 file:py-3 file:px-4 file:rounded-l-lg file:border-0 file:text-sm file:font-medium file:bg-primary-500 file:text-white hover:file:bg-primary-600 file:cursor-pointer transition-colors" 
                                                           type="file" 
                                                           name="image" 
                                                           accept="image/*">
                                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ __('PNG, JPG, WEBP - max 2MB') }}</p>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Title')}}</label>
                                                <input type="text" name="title" value="{{ $step->title }}" class="w-full px-4 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-primary-500 dark:focus:ring-primary-600 focus:border-transparent text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 transition" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{__('Content')}}</label>
                                                <textarea name="content" rows="4" class="w-full px-4 py-2.5 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-primary-500 dark:focus:ring-primary-600 focus:border-transparent text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 transition resize-none" required>{{ $step->content }}</textarea>
                                            </div>
                                            <div class="flex items-center justify-end space-x-3">
                                                <button @click="editing = false" type="button" class="btn-secondary">{{__('Cancel')}}</button>
                                                <button type="submit" class="btn-primary">{{__('Update Step')}}</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="text-lg font-medium text-gray-600 dark:text-gray-400">{{__('No steps added yet')}}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-500 mt-1">{{__('Click "Add Step" to create your first tutorial step')}}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection
