<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['film']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['film']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<a href="<?php echo e(route('films.show', $film->id)); ?>" class="group cursor-pointer block">
    <div class="relative aspect-[2/3] rounded-lg overflow-hidden bg-gray-800 mb-3">
        <!-- Image du film -->
        <?php if(isset($film->image) && $film->image): ?>
            <img src="<?php echo e(asset('images/posters/' . $film->image)); ?>" 
                 alt="<?php echo e($film->titre); ?>" 
                 class="absolute inset-0 w-full h-full object-cover">
        <?php else: ?>
            <!-- Placeholder pour l'image -->
            <div class="absolute inset-0 bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center">
                <svg class="w-16 h-16 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"/>
                </svg>
            </div>
        <?php endif; ?>
        
        <!-- Rating Badge -->
        <div class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded pointer-events-none z-10">
            <?php echo e(number_format($film->note * 20, 0)); ?>%
        </div>

        <!-- Duration Badge -->
        <div class="absolute top-2 right-2 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded pointer-events-none z-10">
            <?php echo e($film->duree); ?>min
        </div>

        <!-- Hover Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-70 transition-all duration-300 flex flex-col items-center justify-center p-4 pointer-events-none">
            <svg class="w-16 h-16 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/>
            </svg>
            <p class="text-white text-xs text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 line-clamp-3">
                <?php echo e($film->synopsis); ?>

            </p>
        </div>
    </div>

    <h3 class="text-white font-medium text-sm group-hover:text-pink-500 transition-colors line-clamp-2 mb-1">
        <?php echo e($film->titre); ?>

    </h3>
    <p class="text-gray-500 text-xs"><?php echo e($film->date_sortie->format('Y')); ?></p>
    <div class="flex items-center gap-1 mt-1">
        <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
        </svg>
        <span class="text-gray-400 text-xs"><?php echo e(number_format($film->note, 1)); ?>/5</span>
    </div>
</a>

<?php /**PATH C:\Users\trist\WebstormProjects\cinehub\resources\views/components/film-card.blade.php ENDPATH**/ ?>