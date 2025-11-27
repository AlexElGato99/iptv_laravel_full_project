<!-- End Announcement Banner -->
<header
    class="w-full z-40 bg-transparent backdrop-blur-lg sticky top-0 transition-all duration-300 <?php if(isset($class)): ?><?php echo e($class); ?><?php endif; ?>"
    x-data="{ scrolled: false }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 40 })"
    :style="scrolled ? 'background-color: #000000 !important;' : ''">
    <div class="max-w-7xl mx-auto px-6 lg:px-2">
        <div class="flex items-center relative h-16">

            <?php if(empty($hamburger)): ?>
            <div class="lg:hidden mr-5">
                <!-- Hamburger button -->
                <button
                    class="hamburger text-gray-700 dark:text-gray-100"
                    :class="{ 'active': sidebarToggle }"
                    @click.stop="sidebarToggle = !sidebarToggle"
                    aria-controls="mobile-nav"
                    :aria-expanded="sidebarToggle"
                >
                    <span class="sr-only">Menu</span>
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <rect y="4" width="24" height="1.5"/>
                        <rect y="11" width="24" height="1.5"/>
                        <rect y="18" width="24" height="1.5"/>
                    </svg>
                </button>
            </div>
            <?php endif; ?>
            <!-- Site branding -->
            <div class="shrink-0 lg:ml-0 flex items-center gap-x-5">

                <!-- Logo -->
                <a class="" href="<?php echo e(route('index')); ?>">
                    <?php if(config('settings.logo')): ?>
                        <img src="<?php echo e(asset('static/img/'.config('settings.logo'))); ?>" class="w-full h-7"
                             alt="<?php echo e(config('settings.site_name')); ?>">
                    <?php else: ?>
                        <?php if (isset($component)) { $__componentOriginalc9b691e47e4aeaac2320d6494f20beb6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc9b691e47e4aeaac2320d6494f20beb6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.logo','data' => ['height' => '24','class' => 'text-gray-700 dark:text-white']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['height' => '24','class' => 'text-gray-700 dark:text-white']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc9b691e47e4aeaac2320d6494f20beb6)): ?>
<?php $attributes = $__attributesOriginalc9b691e47e4aeaac2320d6494f20beb6; ?>
<?php unset($__attributesOriginalc9b691e47e4aeaac2320d6494f20beb6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc9b691e47e4aeaac2320d6494f20beb6)): ?>
<?php $component = $__componentOriginalc9b691e47e4aeaac2320d6494f20beb6; ?>
<?php unset($__componentOriginalc9b691e47e4aeaac2320d6494f20beb6); ?>
<?php endif; ?>
                    <?php endif; ?>
                </a>
            </div>
            <?php if((config('settings.layout') == 'vertical') OR (isset($landing) AND $landing == 'active')): ?>
                
                <nav class="hidden lg:flex flex-1 justify-center mx-8">
                    <ul class="flex justify-center flex-wrap items-center text-sm gap-x-2">
                        <?php $__currentLoopData = config('menus', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($menu->layout == 'all' OR $menu->layout == 'header'): ?>
                                <?php if($menu->route): ?>
                                    <li class="<?php if($loop->index > 6): ?><?php echo e('hidden 2xl:block'); ?><?php endif; ?>">
                                        <a href="<?php echo e(route($menu->route)); ?>"
                                           class="px-3.5 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 hover:border-primary-500 dark:hover:text-gray-100 hover:rounded-lg flex items-center relative after:absolute after:inset-0 after:rounded-lg hover:after:w-full after:transition hover:after:bg-gray-400/10">
                                            <div
                                                class="tracking-tight font-medium whitespace-nowrap flex-1"><?php echo e(__($menu->title)); ?></div>
                                        </a>
                                    </li>
                                <?php elseif($menu->url): ?>
                                    <li class="<?php if($loop->index > 6): ?><?php echo e('hidden 2xl:block'); ?><?php endif; ?>">
                                        <a href="<?php echo e($menu->url); ?>"
                                           class="px-3.5 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 hover:border-primary-500 dark:hover:text-gray-100 hover:rounded-lg flex items-center relative after:absolute after:inset-0 after:rounded-lg hover:after:w-full after:transition hover:after:bg-gray-400/10">
                                            <div
                                                class="tracking-tight font-medium whitespace-nowrap flex-1"><?php echo e(__($menu->title)); ?></div>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </nav>
            <?php endif; ?>
            

            <nav class="flex ml-auto rtl:mr-auto rtl:ml-0">
                <ul class="flex grow justify-end flex-wrap items-center text-sm gap-x-6 lg:gap-x-7">
                    <?php if(auth()->guard()->guest()): ?>
                        <li class="hidden lg:block">
                            <a href="<?php echo e(route('login')); ?>"
                               class="text-gray-700 dark:text-gray-400 dark:hover:text-white hover:text-primary-500 inline-flex items-center px-1 py-2 text-sm"><?php echo e(__('Sign in')); ?></a>
                        </li>
                        <?php if(config('settings.register') != 'disable'): ?>
                            <li class="hidden lg:block">
                                <a href="<?php echo e(route('register')); ?>"
                                   class="bg-primary-500 rounded-full border-transparent text-white dark:text-gray-200 hover:text-white hover:bg-primary-500 transition-all inline-flex items-center px-6 lg:px-8 py-3.5 text-sm group ">

                                    <span><?php echo e(__('Sign up')); ?></span>
                                    <span
                                        class="tracking-normal  group-hover:translate-x-0.5 transition-transform duration-150 ease-in-out ml-3">-&gt;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="block lg:hidden">
                            <a href="<?php echo e(route('login')); ?>"
                               class="bg-primary-500 rounded-full border-transparent text-white dark:text-gray-200 hover:text-white hover:bg-primary-500 transition-all inline-flex items-center w-10 h-10 flex items-center justify-center text-sm group ">
                                <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'user','class' => 'w-5 h-5','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'user','class' => 'w-5 h-5','stroke' => 'currentColor']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $attributes = $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $component = $__componentOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
                            </a>
                        </li>
                    <?php else: ?>

                        <?php if(Auth::user()->account_type == 'admin'): ?>
                            <li class="hidden lg:block">
                                <a href="<?php echo e(route('admin.index')); ?>" target="_blank"
                                   class="w-5 h-5 flex items-center text-gray-500 dark:text-gray-400 dark:hover:text-primary-500 hover:text-primary-500 justify-center hover:text-primary-500 transition duration-150 rounded-full">
                                    <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'external','class' => 'w-5 h-5','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'external','class' => 'w-5 h-5','stroke' => 'currentColor']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $attributes = $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $component = $__componentOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
                                </a>
                            </li>
                            <li class="w-px h-5 bg-gray-200 dark:bg-gray-800 hidden lg:block"></li>
                        <?php endif; ?>
                        <li class="relative inline-flex" x-data="{ open: false }">
                            <button
                                class="inline-flex justify-center items-center group"
                                aria-haspopup="true"
                                @click.prevent="open = !open" :aria-expanded="open" aria-expanded="false">
                                <?php echo gravatar(Auth::user()->name,Auth::user()->avatarurl,'h-9 w-9 rounded-full bg-primary-500 text-xs font-bold flex items-center justify-center text-white'); ?>

                            </button>
                            <div
                                class="origin-top-right z-10 absolute inset-x-0 top-full mt-3 bg-white py-6 w-56 px-3 left-auto right-0 lg:-mr-1.5 lg:rounded-xl shadow-lg border border-gray-100 text-sm divide-y divide-gray-100 dark:bg-gray-900 dark:border-gray-900 rtl:lg:mr-0 rtl:left-0 rtl:right-auto"
                                @click.outside="open = false" @keydown.escape.window="open = false" x-show="open"
                                x-transition:enter="transition ease-out duration-200 transform"
                                x-transition:enter-start="opacity-0 -trangray-y-2"
                                x-transition:enter-end="opacity-100 trangray-y-0"
                                x-transition:leave="transition ease-out duration-200"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0" style="display: none;">
                                <div class="">


                                    <a class="w-full py-2.5 px-6 inline-flex items-center gap-5 text-sm text-center text-gray-500 rounded-lg hover:bg-gray-50 relative after:absolute after:-bottom-2 after:rounded-full after:left-0 after:right-0 after:h-0.5 dark:text-gray-400 dark:hover:text-gray-300 dark:hover:bg-gray-700/50 whitespace-nowrap"
                                       href="<?php echo e(route('profile',Auth::user()->username)); ?>">

                                        <?php echo e(__('My profile')); ?>

                                    </a>
                                    <a class="w-full py-2.5 px-6 inline-flex items-center gap-5 text-sm text-gray-500 rounded-lg hover:bg-gray-50 relative after:absolute after:-bottom-2 after:rounded-full after:left-0 after:right-0 after:h-0.5 dark:text-gray-400 dark:hover:text-gray-300 dark:hover:bg-gray-700/50"
                                       href="<?php echo e(route('profile.orders',['username'=>Auth::user()->username])); ?>">

                                        <?php echo e(__('My Orders')); ?>

                                    </a>
                                    <?php if(config('settings.subscription') == 'active'): ?>
                                        <div class="border-t border-gray-100 dark:border-gray-800/50 mt-4 pt-4"></div>
                                        <a class="w-full py-2.5 px-6 inline-flex items-center gap-5 text-sm text-center text-gray-500 rounded-lg hover:bg-gray-50 relative after:absolute after:-bottom-2 after:rounded-full after:left-0 after:right-0 after:h-0.5 dark:text-gray-400 dark:hover:text-gray-300 dark:hover:bg-gray-700/50"
                                           href="<?php echo e(route('subscription.billing')); ?>">

                                            <?php echo e(__('Billing')); ?>

                                        </a>
                                        <a class="w-full py-2.5 px-6 inline-flex items-center gap-5 text-sm text-center text-gray-500 rounded-lg hover:bg-gray-50 relative after:absolute after:-bottom-2 after:rounded-full after:left-0 after:right-0 after:h-0.5 dark:text-gray-400 dark:hover:text-gray-300 dark:hover:bg-gray-700/50"
                                           href="<?php echo e(route('pricing')); ?>">
                                            <?php echo e(__('Subscription')); ?>

                                        </a>
                                    <?php endif; ?>
                                    <div class="border-t border-gray-100 dark:border-gray-800/50 mt-4 pt-4"></div>
                                    <a class="w-full py-2.5 px-6 inline-flex items-center gap-5 text-sm text-center text-gray-500 rounded-lg hover:bg-gray-50 relative after:absolute after:-bottom-2 after:rounded-full after:left-0 after:right-0 after:h-0.5 dark:text-gray-400 dark:hover:text-gray-300 dark:hover:bg-gray-700/50"
                                       href="<?php echo e(route('settings')); ?>">
                                        <?php echo e(__('Settings')); ?>

                                    </a>
                                    <a class="w-full py-2.5 px-6 inline-flex items-center gap-5 text-sm text-center text-gray-500 rounded-lg hover:bg-gray-50 relative after:absolute after:-bottom-2 after:rounded-full after:left-0 after:right-0 after:h-0.5 dark:text-gray-400 dark:hover:text-gray-300 dark:hover:bg-gray-700/50"
                                       href="<?php echo e(route('logout')); ?>">
                                        <?php echo e(__('Logout')); ?>

                                    </a>
                                </div>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </div>
</header>

<?php if((config('settings.layout') == 'vertical' AND isset($menu)) OR (isset($landing) AND $landing == 'active')): ?>

<div x-show="sidebarToggle" 
     @click="sidebarToggle = false"
     x-transition:enter="transition-opacity ease-linear duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-30 lg:hidden"
     style="display: none;"></div>

<aside id="sidebar"
       class="fixed top-[64px] bottom-0 group top-0 left-0 bg-white lg:translate-x-0 lg:right-auto lg:bottom-0 dark:scrollbar-y hidden flex-col z-40 dark:bg-gray-950 transition w-full lg:w-64 transition-all duration-200 ease-out"
       :class="[sidebarToggle ? 'translate-x-0 !flex' : '-translate-x-full hidden']">
    <div
        class="flex flex-col overflow-y-auto scrollbar-y h-full px-2 lg:px-4 scrollbar scrollbar-thumb-gray-100 dark:scrollbar-thumb-white/10 scrollbar-thin scrollbar-track-transparent">
        <?php $__currentLoopData = config('menus', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($menu->layout == 'all' OR $menu->layout == 'header'): ?>
                <?php if($menu->route): ?>
                    <a href="<?php echo e(route($menu->route)); ?>"
                       class="px-4 gap-x-5 py-3 text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 hover:bg-gray-50/70 hover:border-primary-500 dark:hover:text-gray-100 dark:hover:bg-gray-900 transition rounded-lg flex items-center ">
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['fill' => 'currentColor','stroke' => 'none','strokeWidth' => '0','name' => ''.e($menu->icon).'','class' => 'w-5 h-5','xBind:class' => 'compactToggle ? \'w-6 h-6\' : \'\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['fill' => 'currentColor','stroke' => 'none','stroke-width' => '0','name' => ''.e($menu->icon).'','class' => 'w-5 h-5','x-bind:class' => 'compactToggle ? \'w-6 h-6\' : \'\'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $attributes = $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $component = $__componentOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
                        <div
                            class="tracking-tighter whitespace-nowrap flex-1 line-clamp-1"
                            :class="compactToggle ? 'lg:hidden' : 'block'"><?php echo e(__($menu->title)); ?></div>
                    </a>
                <?php elseif($menu->url): ?>
                    <a href="<?php echo e($menu->url); ?>"
                       class="px-4 gap-x-5 py-3 text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 hover:bg-gray-50/70 hover:border-primary-500 dark:hover:text-gray-100 dark:hover:bg-gray-900 transition rounded-lg flex items-center ">
                        <div class="w-5 h-5 border-4 rounded-full border-gray-400"
                             x-bind:class="compactToggle ? 'w-6 h-6' : ''"></div>
                        <div
                            class="tracking-tighter whitespace-nowrap flex-1 line-clamp-1"
                            :class="compactToggle ? 'lg:hidden' : 'block'"><?php echo e(__($menu->title)); ?></div>
                    </a>
                <?php endif; ?>
            <?php endif; ?>
            <?php if($loop->index == 5): ?>
                <div class="border-t border-gray-100 dark:border-gray-800/50 my-6"></div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="border-t border-gray-100 dark:border-gray-900/50 mb-6 mt-auto"></div>
        <div class="px-4 lg:px-5 py-6" :class="compactToggle ? 'lg:hidden' : 'block'">
            <div class="flex flex-wrap text-xs text-gray-500 dark:text-gray-500 gap-x-4 gap-y-2">
                <?php $__currentLoopData = config('pages', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('page',$page->slug)); ?>" class="hover:underline"><?php echo e($page->title); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="text-xs mt-4 text-gray-500 dark:text-gray-500">
                © <?php echo e(date('Y')); ?> <?php echo e(config('settings.site_name')); ?></div>
        </div>
    </div>
</aside>
<?php else: ?>


<div x-show="sidebarToggle" 
     @click="sidebarToggle = false"
     x-transition:enter="transition-opacity ease-linear duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-30 lg:hidden"
     style="display: none;"></div>

<aside id="sidebar"
       class="fixed top-[64px] bottom-0 group top-0 left-0 bg-white lg:right-auto lg:bottom-0 dark:scrollbar-y hidden flex-col z-40 dark:bg-gray-950 transition-all duration-200 ease-out w-full"
       :class="[
           sidebarToggle ? 'translate-x-0 !flex' : '-translate-x-full hidden lg:!flex',
           compactToggle ? 'lg:w-20' : 'lg:w-64'
       ]">
    <div
        class="flex flex-col overflow-y-auto scrollbar-y h-full scrollbar scrollbar-thumb-gray-100 dark:scrollbar-thumb-white/10 scrollbar-thin scrollbar-track-transparent"
        :class="compactToggle ? 'px-2 lg:px-2' : 'px-2 lg:px-4'">
        <?php $__currentLoopData = config('menus', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($menu->layout == 'all' OR $menu->layout == 'header'): ?>
                <?php if($menu->route): ?>
                    <a href="<?php echo e(route($menu->route)); ?>"
                       class="gap-x-5 py-3 text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 hover:bg-gray-50/70 hover:border-primary-500 dark:hover:text-gray-100 dark:hover:bg-gray-900 transition rounded-lg flex items-center"
                       :class="compactToggle ? 'px-2 lg:justify-center' : 'px-4'">
                        <?php if($menu->icon): ?>
                            <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['fill' => 'currentColor','stroke' => 'none','strokeWidth' => '0','name' => ''.e($menu->icon).'','class' => 'w-5 h-5','xBind:class' => 'compactToggle ? \'w-6 h-6\' : \'\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['fill' => 'currentColor','stroke' => 'none','stroke-width' => '0','name' => ''.e($menu->icon).'','class' => 'w-5 h-5','x-bind:class' => 'compactToggle ? \'w-6 h-6\' : \'\'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $attributes = $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $component = $__componentOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
                        <?php endif; ?>
                        <div
                            class="tracking-tighter whitespace-nowrap flex-1 line-clamp-1"
                            :class="compactToggle ? 'lg:hidden' : 'block'"><?php echo e(__($menu->title)); ?></div>
                    </a>
                <?php elseif($menu->url): ?>
                    <a href="<?php echo e($menu->url); ?>"
                       class="gap-x-5 py-3 text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 hover:bg-gray-50/70 hover:border-primary-500 dark:hover:text-gray-100 dark:hover:bg-gray-900 transition rounded-lg flex items-center"
                       :class="compactToggle ? 'px-2 lg:justify-center' : 'px-4'">
                        <?php if($menu->icon): ?>
                            <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['fill' => 'currentColor','stroke' => 'none','strokeWidth' => '0','name' => ''.e($menu->icon).'','class' => 'w-5 h-5','xBind:class' => 'compactToggle ? \'w-6 h-6\' : \'\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['fill' => 'currentColor','stroke' => 'none','stroke-width' => '0','name' => ''.e($menu->icon).'','class' => 'w-5 h-5','x-bind:class' => 'compactToggle ? \'w-6 h-6\' : \'\'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $attributes = $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__attributesOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a)): ?>
<?php $component = $__componentOriginal56804098dcf376a0e2227cb77b6cd00a; ?>
<?php unset($__componentOriginal56804098dcf376a0e2227cb77b6cd00a); ?>
<?php endif; ?>
                        <?php endif; ?>
                        <div
                            class="tracking-tighter whitespace-nowrap flex-1 line-clamp-1"
                            :class="compactToggle ? 'lg:hidden' : 'block'"><?php echo e(__($menu->title)); ?></div>
                    </a>
                <?php endif; ?>
            <?php endif; ?>
            <?php if($loop->index == 5): ?>
                <div class="border-t border-gray-100 dark:border-gray-800/50 my-6" :class="compactToggle ? 'lg:hidden' : 'block'"></div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="border-t border-gray-100 dark:border-gray-900/50 mb-6 mt-auto" :class="compactToggle ? 'lg:hidden' : 'block'"></div>
        <div class="py-6" :class="compactToggle ? 'lg:hidden' : 'px-4 lg:px-5 block'">
            <div class="flex flex-wrap text-xs text-gray-500 dark:text-gray-500 gap-x-4 gap-y-2">
                <?php $__currentLoopData = config('pages', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('page',$page->slug)); ?>" class="hover:underline"><?php echo e($page->title); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="text-xs mt-4 text-gray-500 dark:text-gray-500">
                © <?php echo e(date('Y')); ?> <?php echo e(config('settings.site_name')); ?></div>
        </div>
    </div>
</aside>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\watchug\watchug-movie-and-tv-show-streaming-platform\resources\views/partials/navbar.blade.php ENDPATH**/ ?>