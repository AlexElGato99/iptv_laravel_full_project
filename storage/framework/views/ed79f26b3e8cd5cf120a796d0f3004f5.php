<?php if(config('settings.promote_text')): ?>
<div class="fixed bottom-4 left-0 right-0 z-40" x-show="!promote" x-cloak>
    <div
        class="block hover:bg-gray-800 transition duration-300 max-w-2xl mx-auto bg-gray-700/80 backdrop-blur-lg w-full rounded-full p-1.5 px-4 overflow-hidden">
        <div class="flex items-center gap-x-6">
            <div class="w-12 h-12 relative">
                <img src="<?php echo e(asset('static/img/promote.png')); ?>" class="w-full h-auto">
            </div>
            <a href="<?php echo e(config('settings.promote_link')); ?>" class="text-base hover:underline font-medium text-white tracking-tight"><?php echo e(config('settings.promote_text')); ?></a>
            <div
                class="inline-flex cursor-pointer ml-auto rounded-full p-2 text-gray-500 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-50 focus:ring-gray-600  dark:hover:bg-white/20 dark:hover:backdrop-blur-lg dark:text-white/70"
                @click="promote = true">
                <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'close','class' => 'w-5 h-5','fill' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'close','class' => 'w-5 h-5','fill' => 'currentColor']); ?>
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
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php if(config('settings.footer_type') == 'small'): ?>
<style>
    /* Small Footer optimization for small devices */
    @media (max-width: 1023px) {
        .small-footer-copyright {
            margin-bottom: 2rem !important;
        }
    }
</style>
<footer class="w-full lg:py-10 custom-container mt-auto">
    <!-- Grid -->
    <div class="text-center">

        <a class="mx-auto inline-flex mb-5" href="<?php echo e(route('index')); ?>">
            <?php if(config('settings.logo')): ?>
                <img src="<?php echo e(asset('static/img/'.config('settings.logo'))); ?>" class="w-auto h-10"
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
        <!-- End Col -->

        <div class="text-center  max-w-2xl w-full mx-auto">
            <p class="text-gray-500 leading-6"><?php echo e(config('settings.site_about')); ?></p>
        </div>

        <ul class="text-center mt-4">
            <?php $__currentLoopData = config('menus', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($menu->layout == 'all' OR $menu->layout == 'footer'): ?>
                    <?php if($menu->route): ?>
                        <li class="inline-block relative pr-8 last:pr-0 last-of-type:before:hidden before:absolute before:top-1/2 before:right-3 before:-translate-y-1/2 before:content-['/'] before:text-gray-300 dark:before:text-gray-600">
                            <a class="inline-flex gap-x-2 text-sm text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200"
                               href="<?php echo e(route($menu->route)); ?>">
                                <?php echo e(__($menu->title)); ?>

                            </a>
                        </li>
                    <?php elseif($menu->url): ?>
                        <li class="inline-block relative pr-8 last:pr-0 last-of-type:before:hidden before:absolute before:top-1/2 before:right-3 before:-translate-y-1/2 before:content-['/'] before:text-gray-300 dark:before:text-gray-600">
                            <a class="inline-flex gap-x-2 text-sm text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200"
                               href="<?php echo e($menu->url); ?>">
                                <?php echo e(__($menu->title)); ?>

                            </a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <p class="text-gray-500 text-sm mt-4 small-footer-copyright"> © <?php echo e(date('Y')); ?> <?php echo e(config('settings.site_name')); ?>. All rights reserved.</p>
    </div>
    <!-- End Grid -->
</footer>
<?php else: ?>
<style>
    /* Large Footer optimization for small devices */
    @media (max-width: 1023px) {
        .large-footer-logo {
            display: flex !important;
            justify-content: center !important;
            margin-bottom: 1.25rem !important;
        }
        
        .large-footer-description {
            text-align: center !important;
        }
        
        .large-footer-social {
            justify-content: center !important;
        }
        
        .large-footer-buttons {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            gap: 0.75rem !important;
        }
        
        .large-footer-buttons > div {
            justify-content: center !important;
        }
    }
</style>
<footer class="w-full py-12 lg:py-16 custom-container mt-auto border-t border-gray-100 dark:border-gray-800">
    <!-- Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-10 mb-10">
        <!-- Column 1: Logo & Description -->
        <div class="lg:row-span-3">
            <a class="flex-none text-xl text-gray-700 font-semibold dark:text-white inline-block mb-5 large-footer-logo" href="<?php echo e(route('index')); ?>" aria-label="Brand">
                <?php if(config('settings.logo')): ?>
                    <img src="<?php echo e(asset('static/img/'.config('settings.logo'))); ?>" class="w-auto h-10"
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
            <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed large-footer-description"><?php echo e(config('settings.site_about')); ?></p>
            
            <!-- Social Brands -->
            <div class="flex gap-2 mt-6 large-footer-social">
                <?php if(config('settings.twitter')): ?>
                    <a class="inline-flex justify-center items-center w-10 h-10 text-center text-gray-500 hover:text-white bg-gray-100 hover:bg-primary-500 rounded-lg transition-all duration-200 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-primary-500 dark:hover:text-white"
                       href="<?php echo e(config('settings.twitter')); ?>" target="_blank" rel="noopener">
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'twitter','fill' => 'currentColor','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'twitter','fill' => 'currentColor','class' => 'w-4 h-4']); ?>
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
                <?php endif; ?>
                <?php if(config('settings.facebook')): ?>
                    <a class="inline-flex justify-center items-center w-10 h-10 text-center text-gray-500 hover:text-white bg-gray-100 hover:bg-primary-500 rounded-lg transition-all duration-200 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-primary-500 dark:hover:text-white"
                       href="<?php echo e(config('settings.facebook')); ?>" target="_blank" rel="noopener">
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'facebook','fill' => 'currentColor','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'facebook','fill' => 'currentColor','class' => 'w-4 h-4']); ?>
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
                <?php endif; ?>
                <?php if(config('settings.instagram')): ?>
                    <a class="inline-flex justify-center items-center w-10 h-10 text-center text-gray-500 hover:text-white bg-gray-100 hover:bg-primary-500 rounded-lg transition-all duration-200 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-primary-500 dark:hover:text-white"
                       href="<?php echo e(config('settings.instagram')); ?>" target="_blank" rel="noopener">
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'instagram','fill' => 'currentColor','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'instagram','fill' => 'currentColor','class' => 'w-4 h-4']); ?>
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
                <?php endif; ?>
                <?php if(config('settings.youtube')): ?>
                    <a class="inline-flex justify-center items-center w-10 h-10 text-center text-gray-500 hover:text-white bg-gray-100 hover:bg-primary-500 rounded-lg transition-all duration-200 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-primary-500 dark:hover:text-white"
                       href="<?php echo e(config('settings.youtube')); ?>" target="_blank" rel="noopener">
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'youtube','fill' => 'currentColor','class' => 'w-4 h-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'youtube','fill' => 'currentColor','class' => 'w-4 h-4']); ?>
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
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Column 2 & 3: Browse Links (Split in half) -->
        <?php
            $menus = config('menus', []);
            $filteredMenus = $menus->filter(function($menu) {
                return $menu->layout == 'all' || $menu->layout == 'footer';
            })->values();
            $menusCount = $filteredMenus->count();
            $halfCount = ceil($menusCount / 2);
        ?>
        
        <div class="lg:row-span-3 text-center">
            <ul class="space-y-3 text-sm">
                <?php $__currentLoopData = $filteredMenus->take($halfCount); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($menu->route): ?>
                        <li>
                            <a href="<?php echo e(route($menu->route)); ?>"
                               class="text-gray-600 hover:text-white dark:text-gray-400 dark:hover:text-white transition-colors duration-200">
                                <?php echo e(__($menu->title)); ?>

                            </a>
                        </li>
                    <?php elseif($menu->url): ?>
                        <li>
                            <a href="<?php echo e($menu->url); ?>"
                               class="text-gray-600 hover:text-white dark:text-gray-400 dark:hover:text-white transition-colors duration-200">
                                <?php echo e(__($menu->title)); ?>

                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        
        <div class="lg:row-span-3 text-center">
            <ul class="space-y-3 text-sm">
                <?php $__currentLoopData = $filteredMenus->slice($halfCount); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($menu->route): ?>
                        <li>
                            <a href="<?php echo e(route($menu->route)); ?>"
                               class="text-gray-600 hover:text-white dark:text-gray-400 dark:hover:text-white transition-colors duration-200">
                                <?php echo e(__($menu->title)); ?>

                            </a>
                        </li>
                    <?php elseif($menu->url): ?>
                        <li>
                            <a href="<?php echo e($menu->url); ?>"
                               class="text-gray-600 hover:text-white dark:text-gray-400 dark:hover:text-white transition-colors duration-200">
                                <?php echo e(__($menu->title)); ?>

                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        
        <!-- Column 4: Pages -->
        <div class="lg:row-span-3 text-center">
            <ul class="space-y-3 text-sm">
                <?php $__currentLoopData = config('pages', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>
                        <a href="<?php echo e(route('page',$page->slug)); ?>"
                           class="text-gray-600 hover:text-white dark:text-gray-400 dark:hover:text-white transition-colors duration-200">
                            <?php echo e($page->title); ?>

                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        
        <!-- Column 5: Language Switcher & WhatsApp -->
        <div class="lg:row-span-3 space-y-3 text-right large-footer-buttons">
            <div class="text-white inline-flex relative" x-data="{ open: false }">
                <button type="button" class="inline-flex items-center gap-x-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 rounded-lg transition-colors duration-200"
                                  @click.prevent="open = !open" :aria-expanded="open" aria-expanded="false">
                    <?php
                        $selectLang = \App\Models\Language::where('code',app()->getLocale())->first();
                    ?>
                    <img src="<?php echo e(asset('static/img/flags/'.$selectLang->code.'.svg')); ?>" class="h-4 w-auto rounded">
                    <span><?php echo e($selectLang->name); ?></span>
                    <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'swap','class' => 'w-4 h-4','stroke' => 'currentColor','strokeWidth' => '1.75']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'swap','class' => 'w-4 h-4','stroke' => 'currentColor','stroke-width' => '1.75']); ?>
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
                </button>
                <div
                    class="z-10 absolute w-52 bottom-full mb-3 bg-white p-2 left-0 rounded-xl shadow-xl border border-gray-200 text-sm dark:bg-gray-800 dark:border-gray-700"
                    @click.outside="open = false" @keydown.escape.window="open = false" x-show="open"
                    x-transition:enter="transition ease-out duration-200 transform"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-out duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0" style="display: none;">
                    <div class="w-full">
                        <ul class="grid grid-cols-1">
                            <?php $__currentLoopData = \App\Models\Language::get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(route('lang.switch',$language->code)); ?>"
                                       class="text-gray-600 dark:text-gray-300 hover:text-primary-500 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-700/50 py-2.5 px-3 rounded-lg flex gap-x-3 items-center transition-colors duration-200">
                                        <img src="<?php echo e(asset('static/img/flags/'.$language->code.'.svg')); ?>"
                                             class="h-4 w-auto rounded">
                                        <span class="font-medium"><?php echo e($language->name); ?></span>
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- WhatsApp Button -->
            <?php if(config('settings.whatsapp_number')): ?>
            <div class="flex justify-end">
                <a href="https://wa.me/<?php echo e(config('settings.whatsapp_number')); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-x-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-green-500 hover:text-white dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-green-500 dark:hover:text-white rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                    </svg>
                    <span>WhatsApp</span>
                </a>
            </div>
            <?php endif; ?>
            
            <!-- Scroll to Top Button -->
            <div class="flex justify-end">
                <button type="button" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-primary-500 hover:text-white dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-primary-500 dark:hover:text-white rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <!-- End Grid -->
    
    <!-- Copyright - Centered -->
    <div class="text-center pt-8 border-t border-gray-200 dark:border-gray-800">
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-8">
            © <?php echo e(date('Y')); ?> <?php echo e(config('settings.site_name')); ?>. All rights reserved.
        </p>
    </div>

</footer>
<?php endif; ?>
<?php if(config('settings.cookie')): ?>
    <div
        class="fixed bottom-4 right-4 z-[60] sm:max-w-lg" x-show="!cookiePolicy" x-cloak>
        <!-- Card -->
        <div class="p-7 bg-white rounded-2xl shadow-sm dark:bg-gray-800">
            <div class="flex gap-x-6">
                <svg class="h-10" xmlns="http://www.w3.org/2000/svg"
                     xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                     viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
<path style="fill:#FFC033;" d="M471.801,434.713C423.206,484.554,358.118,512,288.536,512c-13.594,0-26.945-1.07-39.97-3.114
	C126.312,489.645,32.533,383.558,32.533,255.997c0-68.08,26.308-132.124,74.091-180.327c38.833-39.172,88.241-64.261,141.941-72.588
	c12.376-1.936,24.968-2.965,37.723-3.074c27.798-0.217,55.217,3.967,81.444,12.498c8.652,2.816,15.49,9.681,18.279,18.347
	c2.789,8.652,1.232,18.184-4.143,25.482c-19.308,26.254-29.517,57.41-29.517,90.109c0,48.636,22.422,93.197,61.54,122.267
	c8.896,6.608,12.863,18.239,9.884,28.949c-1.977,7.095-2.979,14.434-2.979,21.813c0,30.574,16.898,58.29,44.087,72.358
	c7.555,3.9,12.877,11.252,14.244,19.674C480.48,419.927,477.745,428.606,471.801,434.713z"/>
                    <path style="fill:#F9A926;" d="M471.801,434.713C423.206,484.554,358.118,512,288.536,512c-13.594,0-26.945-1.07-39.97-3.114V3.082
	c12.376-1.936,24.968-2.965,37.723-3.074c27.798-0.217,55.217,3.967,81.444,12.498c8.652,2.816,15.49,9.681,18.279,18.347
	c2.789,8.652,1.232,18.184-4.143,25.482c-19.308,26.254-29.517,57.41-29.517,90.109c0,48.636,22.422,93.197,61.54,122.267
	c8.896,6.608,12.863,18.239,9.884,28.949c-1.977,7.095-2.979,14.434-2.979,21.813c0,30.574,16.898,58.29,44.087,72.358
	c7.555,3.9,12.877,11.252,14.244,19.674C480.48,419.927,477.745,428.606,471.801,434.713z"/>
                    <path style="fill:#A6673A;" d="M270.027,177.519c0,31.237-25.401,56.638-56.638,56.638s-56.638-25.401-56.638-56.638
	s25.401-56.638,56.638-56.638S270.027,146.282,270.027,177.519z"/>
                    <path style="fill:#99522E;" d="M270.027,177.519c0,31.237-25.401,56.638-56.638,56.638V120.88
	C244.625,120.88,270.027,146.282,270.027,177.519z"/>
                    <path style="fill:#A6673A;" d="M253.63,315.709c0,35.665-29.03,64.681-64.695,64.681s-64.681-29.016-64.681-64.681
	s29.016-64.695,64.681-64.695S253.63,280.044,253.63,315.709z"/>
                    <path style="fill:#99522E;" d="M253.63,315.709c0,35.665-29.03,64.681-64.695,64.681V251.014
	C224.6,251.014,253.63,280.044,253.63,315.709z"/>
                    <path style="fill:#A6673A;" d="M356.751,362.314c0,27.134-22.084,49.218-49.232,49.218c-27.134,0-49.218-22.084-49.218-49.218
	c0-27.148,22.084-49.232,49.218-49.232C334.667,313.082,356.751,335.166,356.751,362.314z"/>
                    <path style="fill:#99522E;" d="M356.751,362.314c0,27.134-22.084,49.218-49.232,49.218v-98.45
	C334.667,313.082,356.751,335.166,356.751,362.314z"/>
</svg>


                <p class="text-sm text-gray-800 dark:text-gray-200">
                    <?php echo __('By browsing this website, you accept our :cookie.', ['cookie' => mb_strtolower('<a href="'.config('settings.cookie_url').'" target="_blank" class="inline-flex items-center gap-x-1.5 text-primary-500 decoration-2 hover:underline font-medium">'. __('Cookies Policy').'</a>')]); ?>

                </p>

                <div>
                    <button type="button"
                            class="inline-flex rounded-full p-2 text-gray-500 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-50 focus:ring-gray-600  dark:hover:bg-gray-600 dark:text-gray-400"
                            @click="cookiePolicy = true">
                        <span class="sr-only">Dismiss</span>
                        <?php if (isset($component)) { $__componentOriginal56804098dcf376a0e2227cb77b6cd00a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal56804098dcf376a0e2227cb77b6cd00a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.icon','data' => ['name' => 'close','class' => 'w-5 h-5','fill' => 'currentColor']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ui.icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'close','class' => 'w-5 h-5','fill' => 'currentColor']); ?>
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
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\watchug\watchug-movie-and-tv-show-streaming-platform\resources\views/partials/footer.blade.php ENDPATH**/ ?>