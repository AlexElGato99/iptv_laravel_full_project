<div class="grid grid-cols-1 lg:grid-cols-12 gap-x-10 gap-y-3">
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="title" :value="__('Site title')"/>
            <x-form.input id="title" name="title" type="text" class="mt-1 block w-full"
                          value="{{ old('title', config('settings.title')) }}"
                          placeholder="Premium IPTV Subscriptions | Live TV Channels & VOD"/>
            <x-form.error class="mt-2" :messages="$errors->get('title')"/>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="description" :value="__('Site description')"/>
            <x-form.input id="description" name="description" type="text" class="mt-1 block w-full"
                          value="{{ old('description', config('settings.description')) }}"
                          placeholder="Stream thousands of live TV channels in HD and 4K. Premium IPTV service with sports, movies, series, and international content."/>
            <x-form.error class="mt-2" :messages="$errors->get('description')"/>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="browse_title" :value="__('Browse title')"/>
            <x-form.input id="browse_title" name="browse_title" type="text" class="mt-1 block w-full"
                          value="{{ old('browse_title', config('settings.browse_title')) }}"
                          placeholder="Browse Live TV Channels [sortable] | Premium IPTV"/>
            <x-form.error class="mt-2" :messages="$errors->get('browse_title')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[sortable]</span></div>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="browse_description" :value="__('Browse description')"/>
            <x-form.input id="browse_description" name="browse_description" type="text" class="mt-1 block w-full"
                          value="{{ old('browse_description', config('settings.browse_description')) }}"
                          placeholder="Discover [sortable] live TV channels and on-demand content. Browse sports, news, entertainment, and international programming."/>
            <x-form.error class="mt-2" :messages="$errors->get('browse_description')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[sortable]</span></div>
        </div>
    </div>

    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="tag_title" :value="__('Tag title')"/>
            <x-form.input id="tag_title" name="tag_title" type="text" class="mt-1 block w-full"
                          value="{{ old('category_title', config('settings.tag_title')) }}"
                          placeholder="[tag] Content & Channels | Premium IPTV"/>
            <x-form.error class="mt-2" :messages="$errors->get('tag_title')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[tag]</span></div>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="tag_description" :value="__('Tag description')"/>
            <x-form.input id="tag_description" name="tag_description" type="text" class="mt-1 block w-full"
                          value="{{ old('tag_description', config('settings.tag_description')) }}"
                          placeholder="Explore [tag] content and channels. Premium IPTV streaming service."/>
            <x-form.error class="mt-2" :messages="$errors->get('tag_description')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[tag]</span></div>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="search_title" :value="__('Search title')"/>
            <x-form.input id="search_title" name="search_title" type="text" class="mt-1 block w-full"
                          value="{{ old('search_title', config('settings.search_title')) }}"
                          placeholder="Search: [search] | Premium IPTV"/>
            <x-form.error class="mt-2" :messages="$errors->get('search_title')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[search]</span></div>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="search_description" :value="__('Search description')"/>
            <x-form.input id="search_description" name="search_description" type="text" class="mt-1 block w-full"
                          value="{{ old('search_description', config('settings.search_description')) }}"
                          placeholder="Search results for '[search]' on Premium IPTV. Find channels, movies, and series."/>
            <x-form.error class="mt-2" :messages="$errors->get('search_description')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[search]</span></div>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="trending_title" :value="__('Trending title')"/>
            <x-form.input id="trending_title" name="trending_title" type="text" class="mt-1 block w-full"
                          value="{{ old('trending_title', config('settings.trending_title')) }}"
                          placeholder="Trending [sortable] Content | Premium IPTV"/>
            <x-form.error class="mt-2" :messages="$errors->get('trending_title')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[sortable]</span></div>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="trending_description" :value="__('Trending description')"/>
            <x-form.input id="trending_description" name="trending_description" type="text" class="mt-1 block w-full"
                          value="{{ old('trending_description', config('settings.trending_description')) }}"
                          placeholder="Watch [sortable] trending content. Most popular channels, movies, and series on Premium IPTV."/>
            <x-form.error class="mt-2" :messages="$errors->get('trending_description')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[sortable]</span></div>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="broadcasts_title" :value="__('Channels title')"/>
            <x-form.input id="broadcasts_title" name="broadcasts_title" type="text" class="mt-1 block w-full"
                          value="{{ old('broadcasts_title', config('settings.broadcasts_title')) }}"
                          placeholder="Live TV Channels | Premium IPTV Streaming"/>
            <x-form.error class="mt-2" :messages="$errors->get('broadcasts_title')"/>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="broadcasts_description" :value="__('Channels description')"/>
            <x-form.input id="broadcasts_description" name="broadcasts_description" type="text" class="mt-1 block w-full"
                          value="{{ old('broadcasts_description', config('settings.broadcasts_description')) }}"
                          placeholder="Watch live TV channels in HD and 4K. Sports, news, entertainment, and international broadcasts."/>
            <x-form.error class="mt-2" :messages="$errors->get('broadcasts_description')"/>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="broadcast_title" :value="__('Channel title')"/>
            <x-form.input id="broadcast_title" name="broadcast_title" type="text" class="mt-1 block w-full"
                          value="{{ old('broadcast_title', config('settings.broadcast_title')) }}"
                          placeholder="Watch [title] Live | Premium IPTV"/>
            <x-form.error class="mt-2" :messages="$errors->get('broadcast_title')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[title]</span></div>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="broadcast_description" :value="__('Channel description')"/>
            <x-form.input id="broadcast_description" name="broadcast_description" type="text" class="mt-1 block w-full"
                          value="{{ old('broadcast_description', config('settings.broadcast_description')) }}"
                          placeholder="Stream [title] live in HD quality. Watch your favorite channel 24/7 on Premium IPTV."/>
            <x-form.error class="mt-2" :messages="$errors->get('broadcast_description')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[title]</span></div>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="blog_title" :value="__('Blog title')"/>
            <x-form.input id="blog_title" name="blog_title" type="text" class="mt-1 block w-full"
                          value="{{ old('blog_title', config('settings.blog_title')) }}"
                          placeholder="IPTV News & Updates | Premium IPTV Blog"/>
            <x-form.error class="mt-2" :messages="$errors->get('blog_title')"/>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="blog_description" :value="__('Blog description')"/>
            <x-form.input id="blog_description" name="blog_description" type="text" class="mt-1 block w-full"
                          value="{{ old('blog_description', config('settings.blog_description')) }}"
                          placeholder="Latest news, updates, and guides about IPTV streaming and Premium IPTV services."/>
            <x-form.error class="mt-2" :messages="$errors->get('blog_description')"/>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="article_title" :value="__('Article title')"/>
            <x-form.input id="article_title" name="article_title" type="text" class="mt-1 block w-full"
                          value="{{ old('article_title', config('settings.article_title')) }}"
                          placeholder="[title] | Premium IPTV Blog"/>
            <x-form.error class="mt-2" :messages="$errors->get('article_title')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[title]</span></div>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="article_description" :value="__('Article description')"/>
            <x-form.input id="article_description" name="article_description" type="text" class="mt-1 block w-full"
                          value="{{ old('article_description', config('settings.article_description')) }}"
                          placeholder="Read about [title] on the Premium IPTV blog. IPTV news and streaming guides."/>
            <x-form.error class="mt-2" :messages="$errors->get('article_description')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[title]</span></div>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="page_title" :value="__('Page title')"/>
            <x-form.input id="page_title" name="page_title" type="text" class="mt-1 block w-full"
                          value="{{ old('page_title', config('settings.page_title')) }}"
                          placeholder="[title] | Premium IPTV"/>
            <x-form.error class="mt-2" :messages="$errors->get('page_title')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[title]</span></div>
        </div>
    </div>
    <div class="lg:col-span-6">
        <div class="mb-5">
            <x-form.label for="page_description" :value="__('Page description')"/>
            <x-form.input id="page_description" name="page_description" type="text" class="mt-1 block w-full"
                          value="{{ old('page_description', config('settings.page_description')) }}"
                          placeholder="[title] - Premium IPTV Subscriptions. Live TV channels and on-demand streaming."/>
            <x-form.error class="mt-2" :messages="$errors->get('page_description')"/>
            <div class="mt-3 text-xs text-gray-400 dark:text-gray-300 flex items-center space-x-1"><span>{{__('Available variable')}}</span><span class="font-semibold text-primary-500">[title]</span></div>
        </div>
    </div>
</div>
