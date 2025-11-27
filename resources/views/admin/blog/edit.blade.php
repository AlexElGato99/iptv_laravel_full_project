@extends('layouts.admin')
@section('content')

    <form method="POST" action="{{ route('admin.blog.update', $blog->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="lg:flex flex-1 flex-row h-full gap-6">
            <div class="flex-1">
                <div class="mb-5">
                    <x-form.label for="title" :value="__('Title')"/>
                    <x-form.input id="title" class="block mt-1 w-full" type="text" name="title"
                                  value="{{ old('title', $blog->title) }}"
                                  required placeholder="{{__('Title')}}"/>
                    <x-form.error :messages="$errors->get('title')" class="mt-2"/>
                    <div class="flex items-center text-xs mt-2">
                        <span class="font-medium text-gray-500 dark:text-gray-400 mr-2">Slug:</span>
                        <span class="text-gray-600 dark:text-gray-300">{{ $blog->slug }}</span>
                    </div>
                </div>

                <div class="mb-5">
                    <x-form.label for="content" :value="__('Content')"/>
                    <div id="quill-editor" style="height: 400px;" class="bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg"></div>
                    <textarea name="content" id="content-input" class="hidden">{{ old('content', $blog->content) }}</textarea>
                    <x-form.error :messages="$errors->get('content')" class="mt-2"/>
                </div>

                <hr class="my-6 border-gray-100 dark:border-gray-800">

                <div class="mb-5">
                    <x-form.label for="meta_description" :value="__('Meta Description')"/>
                    <x-form.textarea name="meta_description" placeholder="{{__('Meta Description (160 characters max)')}}">{{ old('meta_description', $blog->meta_description) }}</x-form.textarea>
                    <x-form.error :messages="$errors->get('meta_description')" class="mt-2"/>
                </div>
            </div>

            <div class="w-full lg:w-64">
                <div class="border border-gray-200 dark:border-gray-800 rounded-xl p-4 bg-white dark:bg-gray-900 mb-4">
                    <h3 class="font-semibold text-sm text-gray-800 dark:text-white mb-3">{{__('Publish')}}</h3>
                    
                    <div class="mb-3">
                        <x-form.label for="status" :value="__('Status')" class="text-xs"/>
                        <x-form.select name="status" id="status" class="text-sm">
                            <option value="draft" {{ old('status', $blog->status) == 'draft' ? 'selected' : '' }}>{{__('Draft')}}</option>
                            <option value="published" {{ old('status', $blog->status) == 'published' ? 'selected' : '' }}>{{__('Published')}}</option>
                        </x-form.select>
                        <x-form.error :messages="$errors->get('status')" class="mt-2"/>
                    </div>

                    @if($blog->published_at)
                        <div class="mb-3 text-xs text-gray-600 dark:text-gray-400">
                            <strong>{{__('Published:')}}</strong> {{ $blog->published_at->format('M d, Y') }}
                        </div>
                    @endif

                    <div class="mb-3 text-xs text-gray-600 dark:text-gray-400">
                        <strong>{{__('Author:')}}</strong> {{ $blog->author->name }}
                    </div>

                    <div class="flex items-center justify-end space-x-2 pt-3 border-t border-gray-200 dark:border-gray-800">
                        <a href="{{ route('admin.blog.index') }}" class="btn-secondary text-sm px-3 py-1.5">
                            {{__('Cancel')}}
                        </a>
                        <button type="submit" class="btn-primary text-sm px-3 py-1.5">
                            {{__('Update Blog')}}
                        </button>
                    </div>
                </div>

                <div class="border border-gray-200 dark:border-gray-800 rounded-xl p-4 bg-white dark:bg-gray-900">
                    <h3 class="font-semibold text-sm text-gray-800 dark:text-white mb-3">{{__('Featured Image')}}</h3>
                    
                    <div class="flex items-center justify-center w-full"
                         x-data="imageViewer('{{ $blog->featured_image ? asset('storage/' . $blog->featured_image) : '' }}')">
                        <label for="featured-image"
                               class="flex flex-col items-center justify-center w-full aspect-video border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-white dark:hover:bg-gray-700/50 dark:bg-gray-800 hover:bg-gray-50 dark:border-gray-600 dark:hover:border-gray-500 relative overflow-hidden">

                            <div class="flex flex-col items-center justify-center pt-3 pb-3 relative" x-show="!imageUrl">
                                <svg class="w-6 h-6 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">{{__('Click to upload')}}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-400 mt-1">PNG, JPG (MAX. 2MB)</p>
                            </div>
                            
                            <template x-if="imageUrl">
                                <img :src="imageUrl"
                                     class="object-cover w-full h-full absolute inset-0"
                                >
                            </template>
                            
                            <input name="featured_image" id="featured-image" type="file" class="hidden" accept="image/*"
                                   @change="fileChosen">
                        </label>
                    </div>
                    <x-form.error :messages="$errors->get('featured_image')" class="mt-2"/>
                </div>
            </div>
        </div>
    </form>

    @push('javascript')
    <!-- Quill Editor CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    
    <style>
        /* Quill Editor Light Mode */
        .ql-toolbar.ql-snow {
            background-color: #f3f4f6;
            border-color: #d1d5db;
            border-radius: 0.5rem 0.5rem 0 0;
        }
        
        .ql-container.ql-snow {
            border-color: #d1d5db;
            border-radius: 0 0 0.5rem 0.5rem;
        }
        
        .ql-editor {
            background-color: white;
            color: #1f2937;
            min-height: 400px;
        }
        
        .ql-editor.ql-blank::before {
            color: #9ca3af;
        }
        
        /* Quill Editor Dark Mode */
        .dark .ql-toolbar.ql-snow {
            background-color: #374151;
            border-color: #4b5563;
        }
        
        .dark .ql-container.ql-snow {
            border-color: #4b5563;
        }
        
        .dark .ql-editor {
            background-color: #1f2937;
            color: #e5e7eb;
        }
        
        .dark .ql-editor.ql-blank::before {
            color: #6b7280;
        }
        
        .dark .ql-snow .ql-stroke {
            stroke: #e5e7eb;
        }
        
        .dark .ql-snow .ql-fill {
            fill: #e5e7eb;
        }
        
        .dark .ql-snow .ql-picker-label {
            color: #e5e7eb;
        }
        
        .dark .ql-snow .ql-picker-options {
            background-color: #374151;
            border-color: #4b5563;
        }
        
        .dark .ql-snow .ql-picker-item {
            color: #e5e7eb;
        }
        
        .dark .ql-snow .ql-picker-item:hover {
            background-color: #4b5563;
        }
        
        .dark .ql-toolbar.ql-snow button:hover,
        .dark .ql-toolbar.ql-snow button.ql-active {
            background-color: #4b5563;
        }
        
        .dark .ql-snow.ql-toolbar button:hover .ql-stroke,
        .dark .ql-snow .ql-toolbar button.ql-active .ql-stroke {
            stroke: #fff;
        }
        
        .dark .ql-snow.ql-toolbar button:hover .ql-fill,
        .dark .ql-snow .ql-toolbar button.ql-active .ql-fill {
            fill: #fff;
        }
    </style>
    
    <!-- Quill Editor JS -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    
    <script>
        // Initialize Quill editor
        var quill = new Quill('#quill-editor', {
            theme: 'snow',
            placeholder: 'Write your blog content here...',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                    [{ 'font': [] }],
                    [{ 'size': ['small', false, 'large', 'huge'] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'script': 'sub'}, { 'script': 'super' }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'indent': '-1'}, { 'indent': '+1' }],
                    [{ 'align': [] }],
                    ['blockquote', 'code-block'],
                    ['link', 'image', 'video'],
                    ['clean']
                ]
            }
        });

        // Load existing content
        var existingContent = {!! json_encode(old('content', $blog->content)) !!};
        if (existingContent) {
            quill.root.innerHTML = existingContent;
        }

        // Image upload handler
        quill.getModule('toolbar').addHandler('image', function() {
            const input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');
            input.click();

            input.onchange = async function() {
                const file = input.files[0];
                if (file) {
                    const formData = new FormData();
                    formData.append('file', file);

                    try {
                        const response = await fetch('{{ route("admin.blog.upload-image") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: formData
                        });

                        const data = await response.json();
                        if (data.location) {
                            const range = quill.getSelection();
                            quill.insertEmbed(range.index, 'image', data.location);
                        }
                    } catch (error) {
                        console.error('Upload failed:', error);
                        alert('Image upload failed. Please try again.');
                    }
                }
            };
        });

        // Sync Quill content to hidden textarea on form submit
        document.querySelector('form').addEventListener('submit', function() {
            document.querySelector('#content-input').value = quill.root.innerHTML;
        });
    </script>
    @endpush
@endsection
