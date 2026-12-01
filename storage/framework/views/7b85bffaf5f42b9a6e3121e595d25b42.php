<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['seed' => 'go', 'variant' => null, 'label' => null, 'dark' => false]));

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

foreach (array_filter((['seed' => 'go', 'variant' => null, 'label' => null, 'dark' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php if(setting("default_photo") && setting("effects_3d", "0") !== "1"): ?>
<img src="<?php echo e(setting("default_photo")); ?>" alt="<?php echo e($label ?? ""); ?>" class="photo-fallback" loading="lazy" style="width:100%;height:100%;object-fit:cover">
<?php else: ?>
<?php
    // Hand-tuned illustrated landscape used whenever the admin has not uploaded a photo.
    // Deterministic per seed so each item keeps its own look.
    $h = crc32((string) $seed);
    mt_srand($h);
    $palettes = [
        'dusk' => ['#1b2f2a', '#2c4a42', '#e7a46a', '#f2c69a', ['#3b574a', '#2c4639', '#1f3729', '#14261c']],
        'mist' => ['#c9d3c4', '#e7eadf', '#f4efe2', '#ffffff', ['#9fb09a', '#7b9278', '#536d53', '#2e4a33']],
        'dawn' => ['#2b3d4f', '#7d8f99', '#f0b48a', '#ffe3c4', ['#5b6f6c', '#425a50', '#2c4637', '#1a2f22']],
        'moss' => ['#dfe5d3', '#eef0e6', '#e9d9b8', '#fff6e0', ['#a9b99a', '#6b8f5e', '#3d6243', '#1f3a26']],
        'night' => ['#0a1711', '#173726', '#355a4a', '#cfe0b8', ['#22402f', '#1a3324', '#12261a', '#0b1a11']],
    ];
    $keys = $dark ? ["dusk", "dawn", "night"] : array_keys($palettes);
    $pal = $palettes[$variant && isset($palettes[$variant]) ? $variant : $keys[$h % count($keys)]];
    [$skyTop, $skyBot, $sunC, $glow, $ridges] = $pal;
    $id = 'sa'.substr(md5($seed.$variant), 0, 8);
    $sunX = mt_rand(180, 620);
    $sunY = mt_rand(150, 250);

    $ridge = function ($base, $amp, $rough) {
        $pts = [];
        $n = 24;
        $y = $base;
        for ($i = 0; $i <= $n; $i++) {
            $x = $i * (800 / $n);
            $y = $base - abs(sin($i * 0.55 + mt_rand(0, 100) / 30)) * $amp + mt_rand(-$rough, $rough);
            $pts[] = round($x).','.round($y);
        }
        return 'M0,600 L'.implode(' L', $pts).' L800,600 Z';
    };
    $layers = [
        [$ridges[0], $ridge(330, 120, 18)],
        [$ridges[1], $ridge(390, 90, 14)],
        [$ridges[2], $ridge(450, 70, 10)],
    ];
    $trees = [];
    for ($i = 0; $i < 38; $i++) {
        $x = mt_rand(-10, 810);
        $s = mt_rand(18, 46);
        $y = 520 + mt_rand(-30, 20);
        $trees[] = "M{$x},".($y - $s * 2)." L".($x + $s * 0.55).",{$y} L".($x - $s * 0.55).",{$y} Z";
    }
?>
<svg <?php echo e($attributes->merge(['class' => 'scene-art'])); ?> viewBox="0 0 800 600" preserveAspectRatio="xMidYMid slice" role="img" aria-label="<?php echo e($label ?? 'Illustrated landscape'); ?>">
    <defs>
        <linearGradient id="<?php echo e($id); ?>s" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="<?php echo e($skyTop); ?>"/>
            <stop offset="1" stop-color="<?php echo e($skyBot); ?>"/>
        </linearGradient>
        <radialGradient id="<?php echo e($id); ?>g" cx="<?php echo e($sunX / 800); ?>" cy="<?php echo e($sunY / 600); ?>" r=".5">
            <stop offset="0" stop-color="<?php echo e($glow); ?>" stop-opacity=".75"/>
            <stop offset="1" stop-color="<?php echo e($glow); ?>" stop-opacity="0"/>
        </radialGradient>
        <linearGradient id="<?php echo e($id); ?>m" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#fff" stop-opacity="0"/>
            <stop offset="1" stop-color="#fff" stop-opacity=".16"/>
        </linearGradient>
    </defs>
    <rect width="800" height="600" fill="url(#<?php echo e($id); ?>s)"/>
    <rect width="800" height="600" fill="url(#<?php echo e($id); ?>g)"/>
    <circle cx="<?php echo e($sunX); ?>" cy="<?php echo e($sunY); ?>" r="<?php echo e(mt_rand(26, 44)); ?>" fill="<?php echo e($sunC); ?>" opacity=".95"/>
    <?php $__currentLoopData = $layers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => [$c, $d]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <path d="<?php echo e($d); ?>" fill="<?php echo e($c); ?>"/>
        <rect y="<?php echo e(300 + $i * 60); ?>" width="800" height="120" fill="url(#<?php echo e($id); ?>m)"/>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <path d="<?php echo e($ridge(520, 30, 6)); ?>" fill="<?php echo e($ridges[3]); ?>"/>
    <g fill="<?php echo e($ridges[3]); ?>">
        <?php $__currentLoopData = $trees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><path d="<?php echo e($t); ?>"/><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </g>
    <?php if($label): ?>
        <text x="28" y="570" font-family="JetBrains Mono, monospace" font-size="13" letter-spacing="2" fill="<?php echo e($glow); ?>" opacity=".8"><?php echo e(strtoupper($label)); ?></text>
    <?php endif; ?>
</svg>

<?php endif; ?>
<?php /**PATH C:\go-hiking\resources\views/components/scene-art.blade.php ENDPATH**/ ?>