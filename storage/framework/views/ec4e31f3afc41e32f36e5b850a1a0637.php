<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['src' => null, 'seed' => 'x', 'alt' => '', 'variant' => null, 'dark' => false]));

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

foreach (array_filter((['src' => null, 'seed' => 'x', 'alt' => '', 'variant' => null, 'dark' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div <?php echo e($attributes->merge(['class' => 'media'])); ?>>
    <?php if($src): ?>
        <img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>" loading="lazy">
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginal778bfc57818593d7c2175c8c33e9bdab = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal778bfc57818593d7c2175c8c33e9bdab = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.scene-art','data' => ['seed' => $seed,'variant' => $variant,'dark' => $dark]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('scene-art'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['seed' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($seed),'variant' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($variant),'dark' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($dark)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal778bfc57818593d7c2175c8c33e9bdab)): ?>
<?php $attributes = $__attributesOriginal778bfc57818593d7c2175c8c33e9bdab; ?>
<?php unset($__attributesOriginal778bfc57818593d7c2175c8c33e9bdab); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal778bfc57818593d7c2175c8c33e9bdab)): ?>
<?php $component = $__componentOriginal778bfc57818593d7c2175c8c33e9bdab; ?>
<?php unset($__componentOriginal778bfc57818593d7c2175c8c33e9bdab); ?>
<?php endif; ?>
    <?php endif; ?>
</div>
<?php /**PATH C:\go-hiking\resources\views/components/media.blade.php ENDPATH**/ ?>