@extends('layouts.admin')
@section('content')
    <div class="max-w-3xl mx-auto w-full">
        <form method="post">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-10">
                <div class="lg:col-span-6">
                    <div class="mb-5">
                        <x-form.label for="layout" :value="__('Layout')"/>
                        <x-form.select name="layout">
                            <option value="horizontal" @if(config('settings.layout') == 'horizontal')
                                {{'selected'}}
                                @endif>{{__('Horizontal')}}</option>
                            <option value="vertical" @if(config('settings.layout') == 'vertical')
                                {{'selected'}}
                                @endif>{{__('Vertical')}}</option>
                        </x-form.select>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <div class="mb-5">
                        <x-form.label for="color" :value="__('Theme color')"/>
                        <x-form.input id="color" name="color" type="text" class="mt-1 block w-full h-12 colorpicker"
                                      value="{{ old('color', config('settings.color')) }}"
                                      placeholder="{{__('Theme color')}}"/>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <div class="mb-5">
                        <x-form.label for="icon_color" :value="__('Icons color')"/>
                        <x-form.input id="icon_color" name="icon_color" type="text" class="mt-1 block w-full h-12 colorpicker"
                                      value="{{ old('icon_color', config('settings.icon_color')) }}"
                                      placeholder="{{__('Icons color')}}"/>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <div class="mb-5">
                        <x-form.label for="footer_type" :value="__('Footer')"/>
                        <x-form.select name="footer_type">
                            <option value="large" @if(config('settings.footer_type') == 'large')
                                {{'selected'}}
                                @endif>{{__('Large')}}</option>
                            <option value="small" @if(config('settings.footer_type') == 'small')
                                {{'selected'}}
                                @endif>{{__('Small')}}</option>
                        </x-form.select>
                    </div>
                </div>
                <div class="lg:col-span-12">
                    <hr class="my-6 border-gray-100 dark:border-gray-800">
                </div>
            </div>

            <div class="space-y-3 sortable-module">
                @foreach($modules as $module)
                    <div class="rounded-lg border shadow-sm border-gray-200 dark:bg-gray-900 dark:border-gray-800 px-5 divide-y divide-gray-100 card">
                        <div class="" x-data="{ expanded: false }">

                            <div class="py-4 font-medium text-gray-500 dark:text-gray-300 flex items-center space-x-4 js-handle">
                                <x-ui.icon name="swap" class="w-5 h-5 cursor-pointer" stroke="currentColor"/>
                                <span class="flex-1">{{$module->title}}</span>
                                <x-ui.icon name="settings" class="w-5 h-5 cursor-pointer" stroke="currentColor"
                                           @click="expanded = ! expanded"/>
                            </div>
                            <input type="hidden" name="module[{{$module->id}}][sortable]" value="{{$module->sortable}}"
                                   class="sortable-input">
                            <input type="hidden" name="module[{{$module->id}}][id]" value="{{$module->id}}">
                            <div x-show="expanded" x-collapse>
                                <div class="px-2 py-5 border-t border-gray-100 dark:border-gray-800">
                                    @include('admin.customize.partials.'.$module->slug)
                                </div>
                            </div>
                        </div>
                    </div>

                @endforeach
            </div>
            <x-form.primary class="w-full mt-5" size="lg">{{__('Save change')}}</x-form.primary>
        </form>
    </div>

    @push('javascript')
        <script src="{{asset('static/js/jquery.js')}}"></script>
        <script src="{{asset('static/js/sortable.js')}}"></script>
        <script src="{{asset('static/js/colorpicker.js')}}"></script>
        <script>

            sortable('.sortable-module', {
                forcePlaceholderSize: true,
                handle: '.js-handle'
            });
            sortable('.sortable-module')[0].addEventListener('sortupdate', function (e) {
                $('.sortable-module .card').each(function (i, el) {
                    $(el).find('.sortable-input').val(i);
                });
            });
            $('.colorpicker').minicolors({
                control: $(this).attr('data-control') || 'hue',
                inline: $(this).attr('data-inline') === 'true',
                letterCase: 'lowercase',
                opacity: false,
                change: function (hex, opacity) {
                    if (!hex) return;
                    if (opacity) hex += ', ' + opacity;
                    try {
                        console.log(hex);
                    } catch (e) {
                    }
                    $(this).select();
                },
                theme: 'bootstrap'
            });

            function imageViewer(src = '') {
                return {
                    imageUrl: src,

                    fileChosen(event) {
                        this.fileToDataUrl(event, src => this.imageUrl = src)
                    },

                    fileToDataUrl(event, callback) {
                        if (!event.target.files.length) return

                        let file = event.target.files[0],
                            reader = new FileReader()

                        reader.readAsDataURL(file)
                        reader.onload = e => callback(e.target.result)
                    },
                }
            }
        </script>
    @endpush
@endsection
