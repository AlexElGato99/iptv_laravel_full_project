
<?php $__env->startSection('content'); ?>

    <div class="container-fluid mt-16">
        <div class="max-w-4xl mx-auto">
            <!-- Blog Header -->
            <article class="mb-12">
                <!-- Title -->
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">
                    <?php echo e($blog->title); ?>

                </h1>

                <!-- Meta Information -->
                <div class="flex flex-wrap items-center gap-4 text-gray-600 dark:text-gray-400 mb-8 pb-8 border-b border-gray-200 dark:border-gray-800">
                    <div class="flex items-center space-x-2">
                        <div class="w-10 h-10 rounded-full bg-theme flex items-center justify-center text-white font-medium" style="background-color: var(--theme-color);">
                            <?php echo e(strtoupper(substr($blog->author->name, 0, 1))); ?>

                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white"><?php echo e($blog->author->name); ?></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400"><?php echo e(__('Author')); ?></p>
                        </div>
                    </div>
                    <span class="text-gray-300 dark:text-gray-700">•</span>
                    <div>
                        <p class="text-sm"><?php echo e($blog->published_at->format('F d, Y')); ?></p>
                    </div>
                    <span class="text-gray-300 dark:text-gray-700">•</span>
                    <div>
                        <p class="text-sm"><?php echo e($blog->reading_time); ?> <?php echo e(__('min read')); ?></p>
                    </div>
                </div>

                <!-- Featured Image -->
                <?php if($blog->featured_image): ?>
                    <div class="mb-8 rounded-2xl overflow-hidden">
                        <img src="<?php echo e(asset('storage/' . $blog->featured_image)); ?>" 
                             alt="<?php echo e($blog->title); ?>"
                             class="w-full h-auto">
                    </div>
                <?php endif; ?>

                <!-- Content -->
                <div class="prose prose-lg dark:prose-invert max-w-none mb-12 px-4 md:px-6">
                    <div class="text-gray-700 dark:text-gray-300 leading-relaxed">
                        <?php echo $blog->content; ?>

                    </div>
                </div>

                <!-- Share & Back -->
                <div class="flex items-center justify-between pt-8 border-t border-gray-200 dark:border-gray-800">
                    <a href="<?php echo e(route('blogs')); ?>" class="inline-flex items-center text-gray-600 dark:text-gray-400 hover:text-theme dark:hover:text-theme transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <?php echo e(__('Back to all blogs')); ?>

                    </a>

                    <div class="flex items-center space-x-3">
                        <span class="text-sm text-gray-600 dark:text-gray-400"><?php echo e(__('Share:')); ?></span>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(route('blog.show', $blog->slug))); ?>&text=<?php echo e(urlencode($blog->title)); ?>" 
                           target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-blue-500 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(route('blog.show', $blog->slug))); ?>" 
                           target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-blue-600 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Related Blogs -->
            <?php if($relatedBlogs->count() > 0): ?>
                <div class="py-12 border-t border-gray-200 dark:border-gray-800">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8"><?php echo e(__('Related Posts')); ?></h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <?php $__currentLoopData = $relatedBlogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedBlog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <article class="group">
                                <a href="<?php echo e(route('blog.show', $relatedBlog->slug)); ?>" class="block aspect-video overflow-hidden rounded-xl mb-4 relative">
                                    <?php if($relatedBlog->featured_image): ?>
                                        <img src="<?php echo e(asset('storage/' . $relatedBlog->featured_image)); ?>" 
                                             alt="<?php echo e($relatedBlog->title); ?>"
                                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    <?php else: ?>
                                        <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-800 dark:to-gray-900"></div>
                                    <?php endif; ?>
                                </a>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                                    <?php echo e($relatedBlog->published_at->format('M d, Y')); ?>

                                </p>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white group-hover:text-theme transition-colors line-clamp-2">
                                    <a href="<?php echo e(route('blog.show', $relatedBlog->slug)); ?>"><?php echo e($relatedBlog->title); ?></a>
                                </h3>
                            </article>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
        /* Blog Content Styling */
        .prose {
            color: inherit;
        }
        .prose * {
            background-color: transparent !important;
        }
        .prose h1, .prose h2, .prose h3, .prose h4, .prose h5, .prose h6 {
            color: var(--text-primary);
            font-weight: 700;
            margin-top: 2em;
            margin-bottom: 1em;
        }
        .prose h2 {
            font-size: 1.875rem;
            line-height: 2.25rem;
        }
        .prose h3 {
            font-size: 1.5rem;
            line-height: 2rem;
        }
        .prose p {
            margin-bottom: 1.25em;
        }
        .prose img {
            border-radius: 0.75rem;
            margin: 2em 0;
        }
        .prose a {
            color: var(--theme-color);
            text-decoration: underline;
        }
        .prose a:hover {
            color: var(--theme-color-hover);
        }
        .prose ul, .prose ol {
            margin: 1.25em 0;
            padding-left: 1.5em;
        }
        .prose li {
            margin: 0.5em 0;
        }
        .prose strong {
            font-weight: 600;
            color: var(--text-primary);
        }
        .prose code {
            padding: 0.2em 0.4em;
            border-radius: 0.25rem;
            font-size: 0.875em;
        }
        .prose pre {
            padding: 1em;
            border-radius: 0.5rem;
            overflow-x: auto;
            margin: 1.5em 0;
        }
        .prose blockquote {
            border-left: 4px solid var(--theme-color);
            padding-left: 1em;
            margin: 1.5em 0;
            font-style: italic;
            color: var(--text-secondary);
        }
    </style>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\watchug\watchug-movie-and-tv-show-streaming-platform\resources\views/blog/show.blade.php ENDPATH**/ ?>