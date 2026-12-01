<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['context' => 'auto']));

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

foreach (array_filter((['context' => 'auto']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $name = setting('site_name', 'Go Hiking');
    $onDark = setting('logo');                       // logo for dark backgrounds
    $onLight = setting('logo_light_bg') ?: $onDark;  // logo for light backgrounds
    $onDark = $onDark ?: $onLight;
    $h = (int) setting('logo_height', 36);
    $showName = setting('logo_show_name', '0') === '1';
?>
<?php if($onDark || $onLight): ?>
    <?php if($context === 'dark'): ?>
        <img src="<?php echo e(media($onDark)); ?>" alt="<?php echo e($name); ?>" style="height:<?php echo e($h); ?>px">
    <?php elseif($context === 'light'): ?>
        <img src="<?php echo e(media($onLight)); ?>" alt="<?php echo e($name); ?>" style="height:<?php echo e($h); ?>px">
    <?php else: ?>
        <img src="<?php echo e(media($onDark)); ?>" alt="<?php echo e($name); ?>" class="logo-on-dark" style="height:<?php echo e($h); ?>px">
        <img src="<?php echo e(media($onLight)); ?>" alt="" aria-hidden="true" class="logo-on-light" style="height:<?php echo e($h); ?>px">
    <?php endif; ?>
    <?php if($showName): ?><span><?php echo e($name); ?></span><?php endif; ?>
<?php else: ?>
    <svg viewBox="0 0 34 34" fill="none"><circle cx="17" cy="17" r="16" stroke="currentColor" stroke-opacity=".35"/><path d="M6 24l7.5-11.5 4.2 6.2 2.8-3.7L28 24H6z" fill="currentColor"/><circle cx="23.5" cy="10" r="2.3" fill="#e07a2f"/></svg>
    <span><?php echo e($name); ?></span>
<?php endif; ?>
<?php /**PATH C:\go-hiking\resources\views/components/brand.blade.php ENDPATH**/ ?>