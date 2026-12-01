<?php if (isset($component)) { $__componentOriginalfefb4fd9b7004fa65f70c415ac76903e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.site','data' => ['title' => 'Campsites','overHero' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Campsites','over-hero' => true]); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['section' => 'page_campsites','crumb' => 'Campsites']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['section' => 'page_campsites','crumb' => 'Campsites']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala9d931d4f11b4d2850df99e991db1dca)): ?>
<?php $attributes = $__attributesOriginala9d931d4f11b4d2850df99e991db1dca; ?>
<?php unset($__attributesOriginala9d931d4f11b4d2850df99e991db1dca); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala9d931d4f11b4d2850df99e991db1dca)): ?>
<?php $component = $__componentOriginala9d931d4f11b4d2850df99e991db1dca; ?>
<?php unset($__componentOriginala9d931d4f11b4d2850df99e991db1dca); ?>
<?php endif; ?>
    <section class="section--tight" style="padding-bottom:100px">
        <div class="wrap">
            <?php if($campsites->count()): ?>
                <div class="grid grid--3" data-reveal data-reveal-stagger>
                    <?php $__currentLoopData = $campsites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('campsite', $c)); ?>" class="post-card">
                            <?php if (isset($component)) { $__componentOriginal01fba5c3fd54b636a2e82ee391a61484 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal01fba5c3fd54b636a2e82ee391a61484 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.media','data' => ['src' => $c->image_url,'seed' => $c->slug,'alt' => $c->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($c->image_url),'seed' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($c->slug),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($c->name)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal01fba5c3fd54b636a2e82ee391a61484)): ?>
<?php $attributes = $__attributesOriginal01fba5c3fd54b636a2e82ee391a61484; ?>
<?php unset($__attributesOriginal01fba5c3fd54b636a2e82ee391a61484); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal01fba5c3fd54b636a2e82ee391a61484)): ?>
<?php $component = $__componentOriginal01fba5c3fd54b636a2e82ee391a61484; ?>
<?php unset($__componentOriginal01fba5c3fd54b636a2e82ee391a61484); ?>
<?php endif; ?>
                            <div class="meta-line"><span><?php echo e($c->location ?? $c->destination?->name); ?></span><span><?php echo e($c->pitches); ?> pitches</span></div>
                            <h3><?php echo e($c->name); ?></h3>
                            <p><?php echo e(Str::limit($c->summary, 120)); ?></p>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:12px"><?php $__currentLoopData = array_slice($c->amenityList(), 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="tag tag--ghost"><?php echo e($a); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                            <b><?php echo e(ugx($c->price_per_night)); ?> <span class="muted" style="font-weight:500">/ pitch / night</span></b>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="empty"><h3>Campsites are coming soon</h3><p>We are scouting the best spots. Check back shortly.</p></div>
            <?php endif; ?>
        </div>
    </section>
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
<?php /**PATH C:\go-hiking\resources\views/site/campsites.blade.php ENDPATH**/ ?>