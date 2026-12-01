<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['product']));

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

foreach (array_filter((['product']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php if(setting("default_photo") && setting("effects_3d", "0") !== "1"): ?>
<img src="<?php echo e(setting("default_photo")); ?>" alt="<?php echo e($product->name); ?>" class="photo-fallback" loading="lazy" style="width:100%;height:100%;object-fit:cover">
<?php else: ?>
<?php
    // Studio-style placeholder for gear without a photo: soft backdrop, contour lines and a large line icon.
    $icon = $product->category->icon ?? 'backpack';
    $h = crc32($product->slug ?? 'x');
    $bgs = [['#e9ece2', '#d9dfcf'], ['#efe9dc', '#e2d8c3'], ['#e2e8e1', '#cfd9cf'], ['#ece7e0', '#ddd3c7']];
    [$a, $b] = $bgs[$h % count($bgs)];
    $id = 'ga'.substr(md5($product->slug ?? 'x'), 0, 6);
?>
<svg <?php echo e($attributes->merge(['class' => 'scene-art'])); ?> viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice" role="img" aria-label="<?php echo e($product->name); ?>">
    <defs>
        <radialGradient id="<?php echo e($id); ?>" cx=".5" cy=".42" r=".7"><stop offset="0" stop-color="<?php echo e($a); ?>"/><stop offset="1" stop-color="<?php echo e($b); ?>"/></radialGradient>
    </defs>
    <rect width="400" height="500" fill="url(#<?php echo e($id); ?>)"/>
    <g fill="none" stroke="#2f5a3a" stroke-opacity=".09">
        <?php for($i = 1; $i < 12; $i++): ?>
            <ellipse cx="<?php echo e(200 + ($h % 60) - 30); ?>" cy="<?php echo e(220 + ($h % 40) - 20); ?>" rx="<?php echo e($i * 26); ?>" ry="<?php echo e($i * 19); ?>" transform="rotate(<?php echo e($h % 50 - 25); ?> 200 220)"/>
        <?php endfor; ?>
    </g>
    <ellipse cx="200" cy="395" rx="96" ry="12" fill="#0e1f17" opacity=".08"/>
    <g transform="translate(110 130) scale(7.5)" color="#173726">
        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $icon,'width' => '24','height' => '24','strokeWidth' => '0.9']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon),'width' => '24','height' => '24','stroke-width' => '0.9']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
    </g>
    <text x="24" y="474" font-family="JetBrains Mono, monospace" font-size="11" letter-spacing="2" fill="#5d6b61"><?php echo e(strtoupper($product->brand ?? 'GO HIKING')); ?></text>
</svg>

<?php endif; ?>
<?php /**PATH C:\go-hiking\resources\views/components/gear-art.blade.php ENDPATH**/ ?>