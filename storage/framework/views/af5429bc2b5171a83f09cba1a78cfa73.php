<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['trip']));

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

foreach (array_filter((['trip']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<a href="<?php echo e(route('trip', $trip)); ?>" class="t-card" data-tilt>
    <div class="media">
        <?php if($trip->image_url): ?>
            <img src="<?php echo e($trip->image_url); ?>" alt="<?php echo e($trip->title); ?>" loading="lazy">
        <?php else: ?>
            <?php if (isset($component)) { $__componentOriginal778bfc57818593d7c2175c8c33e9bdab = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal778bfc57818593d7c2175c8c33e9bdab = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.scene-art','data' => ['seed' => $trip->slug]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('scene-art'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['seed' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trip->slug)]); ?>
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
    <div class="t-card__top">
        <?php if($trip->start_date): ?>
            <div class="t-card__date"><b><?php echo e($trip->start_date->format('d')); ?></b><span><?php echo e($trip->start_date->format('M Y')); ?></span></div>
        <?php else: ?>
            <span class="tag">Flexible dates</span>
        <?php endif; ?>
        <span class="tag tag--ghost" style="color:var(--bone);border-color:rgba(243,240,231,.35)"><?php echo e($trip->type_label); ?></span>
    </div>
    <div class="t-card__body">
        <div class="t-card__meta">
            <span><?php echo e($trip->destination?->name ?? 'Uganda'); ?></span>
            <span><?php echo e($trip->duration_days); ?> <?php echo e(Str::plural('day', $trip->duration_days)); ?></span>
            <?php if($trip->distance): ?><span><?php echo e($trip->distance); ?></span><?php endif; ?>
        </div>
        <h3><?php echo e($trip->title); ?></h3>
        <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:var(--sage)">
            <span class="diff"><?php for($i = 1; $i <= 4; $i++): ?><i class="<?php echo e($i <= $trip->difficulty_level ? 'on' : ''); ?>"></i><?php endfor; ?></span>
            <?php echo e(ucfirst($trip->difficulty)); ?>

        </div>
        <div class="t-card__foot">
            <div class="t-card__price"><small>from</small><?php echo e(ugx($trip->fromPrice())); ?></div>
            <span class="arrow-dot"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
        </div>
    </div>
</a>
<?php /**PATH C:\go-hiking\resources\views/components/trip-card.blade.php ENDPATH**/ ?>