<?php if (isset($component)) { $__componentOriginalfefb4fd9b7004fa65f70c415ac76903e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.site','data' => ['title' => $page->title,'overHero' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->title),'over-hero' => true]); ?>
    <section class="page-hero">
        <?php if (isset($component)) { $__componentOriginal7ac9c8b05042cd39e5ac5d328734921a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.topo','data' => ['seed' => $page->slug]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('topo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['seed' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->slug)]); ?>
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
        <div class="wrap"><div class="crumbs"><a href="<?php echo e(route('home')); ?>">Home</a> / <span><?php echo e($page->title); ?></span></div><h1><?php echo e($page->title); ?></h1></div>
    </section>
    <section class="section"><div class="wrap wrap--narrow prose"><?php echo $page->body; ?></div></section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e)): ?>
<?php $attributes = $__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e; ?>
<?php unset($__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfefb4fd9b7004fa65f70c415ac76903e)): ?>
<?php $component = $__componentOriginalfefb4fd9b7004fa65f70c415ac76903e; ?>
<?php unset($__componentOriginalfefb4fd9b7004fa65f70c415ac76903e); ?>
<?php endif; ?>
<?php /**PATH C:\go-hiking\resources\views/site/page.blade.php ENDPATH**/ ?>