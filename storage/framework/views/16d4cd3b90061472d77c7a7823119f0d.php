<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['seed' => 'topo', 'color' => '#b7c4a5']));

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

foreach (array_filter((['seed' => 'topo', 'color' => '#b7c4a5']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    mt_srand(crc32($seed));
    $cx = mt_rand(300, 900); $cy = mt_rand(150, 450);
    $rings = [];
    for ($i = 1; $i <= 22; $i++) {
        $pts = [];
        $r = $i * 34;
        for ($a = 0; $a <= 36; $a++) {
            $ang = $a / 36 * M_PI * 2;
            $wob = 1 + sin($ang * 3 + $i * 0.4) * 0.08 + sin($ang * 5 + $i) * 0.05;
            $pts[] = round($cx + cos($ang) * $r * 1.35 * $wob).','.round($cy + sin($ang) * $r * $wob);
        }
        $rings[] = 'M'.implode(' L', $pts).'Z';
    }
?>
<svg <?php echo e($attributes->merge(['class' => 'topo'])); ?> viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    <g fill="none" stroke="<?php echo e($color); ?>" stroke-width="1">
        <?php $__currentLoopData = $rings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <path d="<?php echo e($d); ?>" stroke-opacity="<?php echo e($i % 5 === 4 ? '.7' : '.35'); ?>"/>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </g>
</svg>
<?php /**PATH C:\go-hiking\resources\views/components/topo.blade.php ENDPATH**/ ?>