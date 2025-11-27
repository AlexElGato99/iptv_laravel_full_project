<header
    class="sticky top-0 inset-x-0 w-full flex flex-wrap sm:justify-start sm:flex-nowrap z-30 bg-white text-sm dark:bg-gray-950 h-16">
    <nav class="flex basis-full items-center w-full mx-auto px-4 sm:px-6 md:px-8" aria-label="Global">
        <div class="lg:hidden">
            <button
                class="hamburger text-gray-500 dark:text-gray-300"
                :class="{ 'active': sidebarToggle }"
                @click.stop="sidebarToggle = !sidebarToggle"
                aria-controls="mobile-nav"
                :aria-expanded="sidebarToggle"
            >
                <span class="sr-only">Menu</span>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <rect y="4" width="24" height="2"/>
                    <rect y="11" width="24" height="2"/>
                    <rect y="18" width="24" height="2"/>
                </svg>
            </button>
        </div>
        <!-- End Sidebar Toggle -->
        <div class="shrink-0 ml-5 lg:ml-0 flex items-center">
            <a href="<?php echo e(route('admin.index')); ?>" class="text-gray-700 dark:text-gray-100 hover:text-gray-900">
                <img src="<?php echo e(asset('static/img/logo/light-mode-logo.svg')); ?>" alt="Logo" class="h-10 w-auto dark:hidden">
                <img src="<?php echo e(asset('static/img/logo/dark-mode-logo.svg')); ?>" alt="Logo" class="h-10 w-auto hidden dark:block">
            </a>
            <span
                class="text-gray-300 dark:text-gray-500 text-xxs font-semibold ml-4 hidden sm:block">v<?php echo e(env('APP_VERSION')); ?></span>
        </div>

        <div class="w-full flex items-center justify-end ml-auto sm:justify-between sm:gap-x-3 sm:order-3">

            <div class="flex grow justify-end flex-wrap items-center text-sm gap-x-2 text-gray-500 dark:text-gray-400">
                <a class="inline-flex flex-shrink-0 justify-center items-center h-10 w-10 font-medium rounded-full hover:bg-gray-100 dark:hover:bg-gray-800"
                   href="<?php echo e(route('admin.cache.clear')); ?>" data-tippy-content="Clear cache">
                    <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'delete','class' => 'w-5 h-5','stroke' => 'currentColor','strokeWidth' => '1.75']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'delete','class' => 'w-5 h-5','stroke' => 'currentColor','stroke-width' => '1.75']); ?>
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
                <a href="<?php echo e(route('index')); ?>" target="_blank"
                   class="inline-flex flex-shrink-0 justify-center items-center h-10 w-10 font-medium rounded-full hover:bg-gray-100 dark:hover:bg-gray-800">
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
                <input type="checkbox" name="light-switch" id="light-switch" class="light-switch sr-only"/>
                <label
                    class="inline-flex flex-shrink-0 justify-center items-center h-10 w-10 font-medium rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer"
                    for="light-switch">
                    <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'moon-2','class' => 'w-5 h-5 dark:hidden','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'moon-2','class' => 'w-5 h-5 dark:hidden','stroke' => 'currentColor']); ?>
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
                    <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'sun-2','class' => 'w-5 h-5 dark:block hidden','stroke' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'sun-2','class' => 'w-5 h-5 dark:block hidden','stroke' => 'currentColor']); ?>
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
                </label>
                <div class="w-px h-5 bg-gray-200 hidden lg:block mx-4 dark:bg-gray-800"></div>
                <!-- User button -->
                <div class="relative inline-flex" x-data="{ open: false }">
                    <button
                        class="inline-flex justify-center items-center group"
                        aria-haspopup="true"
                        @click.prevent="open = !open" :aria-expanded="open" aria-expanded="false">
                        <?php echo gravatar(Auth::user()->name,Auth::user()->avatarurl,'h-9 w-9 rounded-full bg-primary-500 text-xs font-bold flex items-center justify-center text-white'); ?>

                    </button>
                    <div
                        class="origin-top-right z-10 absolute inset-x-0 top-full mt-3 bg-white py-6 w-56 px-3 left-auto right-0 lg:-mr-1.5 lg:rounded-lg rounded-lg shadow-lg border border-gray-100 text-sm divide-y divide-gray-100 dark:bg-gray-900 dark:border-gray-900"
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
                </div>
            </div>
        </div>
    </nav>
</header>
<?php /**PATH C:\xampp\htdocs\watchug\watchug-movie-and-tv-show-streaming-platform\resources\views/admin/partials/navbar.blade.php ENDPATH**/ ?>