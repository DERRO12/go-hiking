<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['section', 'crumb' => null, 'title' => null, 'text' => null]));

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

foreach (array_filter((['section', 'crumb' => null, 'title' => null, 'text' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $img = content($section.'.image');
    $eyebrow = content($section.'.eyebrow');
?>
<section <?php echo e($attributes->merge(['class' => 'page-hero'.($img ? ' page-hero--image' : '')])); ?>>
    <?php if($img): ?>
        <div class="page-hero__bg"><img src="<?php echo e(media($img)); ?>" alt="" data-parallax="12"></div>
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginal7ac9c8b05042cd39e5ac5d328734921a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.topo','data' => ['seed' => $section]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('topo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['seed' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($section)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a)): ?>
<?php $attributes = $__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a; ?>
<?php unset($__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7ac9c8b05042cd39e5ac5d328734921a)): ?>
<?php $component = $__componentOriginal7ac9c8b05042cd39e5ac5d328734921a; ?>
<?php unset($__componentOriginal7ac9c8b05042cd39e5ac5d328734921a); ?>
<?php endif; ?>
    <?php endif; ?>
    <div class="wrap">
        <div class="crumbs"><a href="<?php echo e(route('home')); ?>">Home</a> / <span><?php echo e($crumb); ?></span></div>
        <?php if($eyebrow): ?><span class="eyebrow eyebrow--light" style="margin-top:18px;display:flex"><?php echo e($eyebrow); ?></span><?php endif; ?>
        <h1 data-split><?php echo $title ?? fancy(content($section.'.title')); ?></h1>
        <?php if($t = $text ?? content($section.'.text')): ?><p><?php echo e($t); ?></p><?php endif; ?>
        <?php echo e($slot); ?>

    </div>
</section>
<?php /**PATH C:\go-hiking\resources\views/components/page-hero.blade.php ENDPATH**/ ?>