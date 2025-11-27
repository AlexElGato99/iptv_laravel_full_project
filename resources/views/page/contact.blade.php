@extends('layouts.app')
@section('content')
        <div class="max-w-2xl lg:max-w-2xl mx-auto py-5 xl:py-10">
                <div class="text-center mb-6">
                    <h1 class="text-2xl xl:text-3xl font-bold bg-gradient-to-r bg-clip-text text-transparent mb-2" style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">{{__('Contact')}}</h1>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">{{__('We\'d love to talk about how we can help you.')}}</p>
                </div>
                
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-200 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-100 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-100 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 rounded-lg">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form method="post">
                    @csrf
                    <div class="mb-5">
                        <x-form.label for="name" :value="__('Name')"/>
                        <x-form.input id="name" class="block mt-1 w-full" type="text" name="name" size="lg"
                                      value="{{ old('name') }}"
                                      required placeholder="{{__('Name')}}"/>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-10">

                        <div class="mb-5">
                            <x-form.label for="email" :value="__('Email')"/>
                            <x-form.input id="email" class="block mt-1 w-full" type="email" name="email"
                                          value="{{ old('email') }}"
                                          required placeholder="{{__('Email')}}"/>
                        </div>
                        <div class="mb-5">
                            <x-form.label for="subject" :value="__('Subject')"/>
                            <x-form.input id="subject" class="block mt-1 w-full" type="text" name="subject"
                                          value="{{ old('subject') }}"
                                          required placeholder="{{__('Subject')}}"/>
                        </div>
                    </div>
                    <div class="mb-5">
                        <x-form.label for="message" :value="__('Message')"/>
                        <x-form.textarea name="message" rows="4" placeholder="{{__('Message')}}">{{ old('message') }}</x-form.textarea>
                    </div>
                    <x-form.primary class="w-full">{{__('Send inquiry')}}</x-form.primary>

                </form>

                <!-- WhatsApp Support Button -->
                <div class="mt-4">
                    <a href="https://wa.me/{{ config('settings.whatsapp_number') ?? '' }}?text={{ urlencode(__('Hello, I need support with my IPTV service.')) }}" 
                       target="_blank"
                       class="w-full inline-flex items-center justify-center gap-3 px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                        {{__('WhatsApp Support')}}
                    </a>
                    <p class="text-center text-xs text-gray-500 dark:text-gray-400 mt-2">
                        {{__('Get instant support via WhatsApp')}}
                    </p>
                </div>

        </div>
@endsection
