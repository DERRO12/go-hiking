<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['product', 'mode' => 'buy']));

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

foreach (array_filter((['product', 'mode' => 'buy']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<article class="p-card">
    <a href="<?php echo e(route('product', $product)); ?>" class="media" aria-label="<?php echo e($product->name); ?>">
        <?php if($product->image_url): ?>
            <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" loading="lazy">
        <?php else: ?>
            <?php if (isset($component)) { $__componentOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gear-art','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gear-art'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f)): ?>
<?php $attributes = $__attributesOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f; ?>
<?php unset($__attributesOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f)): ?>
<?php $component = $__componentOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f; ?>
<?php unset($__componentOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f); ?>
<?php endif; ?>
        <?php endif; ?>
    </a>
    <div class="p-card__tags">
        <?php if($mode === 'hire'): ?>
            <span class="tag tag--pine">Hire</span>
        <?php elseif($product->availability === 'in_stock'): ?>
            <span class="tag tag--pine">In stock</span>
        <?php elseif($product->availability === 'preorder'): ?>
            <span class="tag">Pre-order</span>
        <?php else: ?>
            <span class="tag tag--ghost">Sold out</span>
        <?php endif; ?>
        <?php if($product->condition === 'used'): ?>
            <span class="tag tag--ghost" style="background:var(--paper)">Second Life</span>
        <?php endif; ?>
        <?php if($mode !== 'hire' && $product->discount_percent): ?>
            <span class="tag tag--ember">-<?php echo e($product->discount_percent); ?>%</span>
        <?php endif; ?>
    </div>
    <div class="p-card__quick">
        <?php if($mode === 'hire'): ?>
            <a href="<?php echo e(route('product', $product)); ?>#hire" class="btn btn--light">Pick dates</a>
        <?php elseif($product->hasVariants()): ?>
            <a href="<?php echo e(route('product', $product)); ?>" class="btn btn--light" style="flex:1">Choose options</a>
        <?php elseif($product->availability !== 'out_of_stock'): ?>
            <form method="POST" action="<?php echo e(route('cart.add')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="kind" value="gear"><input type="hidden" name="id" value="<?php echo e($product->id); ?>">
                <button class="btn btn--light">Add to bag</button>
            </form>
            <a href="<?php echo e(wa_link('Hi Go Hiking, I would like to order: '.$product->name.' ('.ugx($product->price).') '.route('product', $product))); ?>" target="_blank" rel="noopener" class="btn btn--wa" style="flex:0 0 42px;padding:0" aria-label="Order on WhatsApp"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'whatsapp']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'whatsapp']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a>
        <?php endif; ?>
    </div>
    <div class="p-card__body">
        <span class="p-card__brand"><?php echo e($product->brand ?? $product->category?->name); ?></span>
        <a href="<?php echo e(route('product', $product)); ?>" class="p-card__name"><?php echo e($product->name); ?></a>
        <?php if($mode === 'hire'): ?>
            <div class="p-card__price"><?php echo e(ugx($product->rent_price_per_day)); ?> <span class="muted" style="font-weight:500;font-size:14px">/ day</span></div>
        <?php else: ?>
            <?php
                [$minP, $maxP] = $product->priceRange();
            ?>
            <div class="p-card__price"><?php echo e($minP !== $maxP ? 'From ' : ''); ?><?php echo e(ugx($minP)); ?> <?php if($product->compare_price && $product->compare_price > $product->price): ?><s><?php echo e(ugx($product->compare_price)); ?></s><?php endif; ?></div>
            <?php if($product->hasVariants()): ?>
                <?php if($sw = $product->swatches()): ?><div class="p-card__swatches" aria-label="Colours"><?php $__currentLoopData = $sw; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><i style="background:<?php echo e($s['hex'] ?? '#999'); ?>" title="<?php echo e($s['label']); ?>"></i><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
                <?php $__currentLoopData = $product->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(($o['type'] ?? '') !== 'color'): ?><span class="p-card__opts"><?php echo e($o['name']); ?>: <?php echo e(collect($o['values'])->pluck('label')->first()); ?><?php if(count($o['values']) > 1): ?>–<?php echo e(collect($o['values'])->pluck('label')->last()); ?><?php endif; ?></span><?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
            <?php if($product->availability === 'preorder'): ?>
                <span class="p-card__note">Ships in <?php echo e($product->lead_time_days); ?> days</span>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</article>
<?php /**PATH C:\go-hiking\resources\views/components/product-card.blade.php ENDPATH**/ ?>