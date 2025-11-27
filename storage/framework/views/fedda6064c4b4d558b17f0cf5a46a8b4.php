
<?php $__env->startSection('content'); ?>

    <div class="container-fluid mt-16">
        <!-- Page Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-extrabold bg-gradient-to-r bg-clip-text text-transparent mb-4" 
                style="background-image: linear-gradient(to right, var(--theme-color) 0%, var(--theme-color) 30%, var(--theme-color-lighter) 100%);">
                <?php echo e(__('Our Blog')); ?>

            </h1>
            <p class="text-xl text-gray-400 max-w-2xl mx-auto">
                <?php echo e(__('Latest news, tips and updates')); ?>

            </p>
        </div>

        <?php if($blogs->count() > 0): ?>
            <!-- Blog Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="group bg-white dark:bg-gray-900 rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-800 hover:shadow-2xl transition-all duration-300">
                        <!-- Featured Image -->
                        <a href="<?php echo e(route('blog.show', $blog->slug)); ?>" class="block aspect-video overflow-hidden relative">
                            <?php if($blog->featured_image): ?>
                                <img src="<?php echo e(asset('storage/' . $blog->featured_image)); ?>" 
                                     alt="<?php echo e($blog->title); ?>"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <?php else: ?>
                                <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-800 dark:to-gray-900 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </a>

                        <!-- Content -->
                        <div class="p-6">
                            <!-- Meta -->
                            <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-3">
                                <span><?php echo e($blog->published_at->format('M d, Y')); ?></span>
                                <span class="mx-2">•</span>
                                <span><?php echo e($blog->reading_time); ?> min read</span>
                            </div>

                            <!-- Title -->
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-theme transition-colors">
                                <a href="<?php echo e(route('blog.show', $blog->slug)); ?>"><?php echo e($blog->title); ?></a>
                            </h2>

                            <!-- Excerpt -->
                            <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">
                                <?php echo e($blog->excerpt); ?>

                            </p>

                            <!-- Author & Read More -->
                            <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-800">
                                <div class="flex items-center space-x-2">
                                    <div class="w-8 h-8 rounded-full bg-theme flex items-center justify-center text-white text-sm font-medium" style="background-color: var(--theme-color);">
                                        <?php echo e(strtoupper(substr($blog->author->name, 0, 1))); ?>

                                    </div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400"><?php echo e($blog->author->name); ?></span>
                                </div>
                                <a href="<?php echo e(route('blog.show', $blog->slug)); ?>" class="text-theme hover:underline text-sm font-medium" style="color: var(--theme-color);">
                                    <?php echo e(__('Read more')); ?> →
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Pagination -->
            <?php if($blogs->hasPages()): ?>
                <div class="flex justify-center">
                    <?php echo e($blogs->links()); ?>

                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- Empty State -->
            <div class="text-center py-16">
                <svg class="w-24 h-24 text-gray-300 dark:text-gray-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
                <p class="text-xl text-gray-500 dark:text-gray-400"><?php echo e(__('No blog posts yet. Check back soon!')); ?></p>
            </div>
        <?php endif; ?>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\watchug\watchug-movie-and-tv-show-streaming-platform\resources\views/blog/index.blade.php ENDPATH**/ ?>