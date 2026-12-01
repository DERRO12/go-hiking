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
<?php
    $variants = $product->variants->where('is_active', true)->values()->map->toFrontend();
?>
<div class="variant-picker" data-variants='<?php echo json_encode($variants, 15, 512) ?>' data-mode="<?php echo e($mode); ?>" data-wa-base="<?php echo e(wa_link('__MSG__')); ?>" data-name="<?php echo e($product->name); ?>" data-url="<?php echo e(route('product', $product)); ?>">
    <?php $__currentLoopData = $product->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="opt">
            <div class="opt__label"><?php echo e($opt['name']); ?>: <b data-opt-current="<?php echo e($opt['name']); ?>"></b>
                <?php if($loop->last && $product->size_guide && stripos($opt['name'], 'size') !== false): ?>
                    <a href="<?php echo e(media($product->size_guide)); ?>" target="_blank" rel="noopener" class="opt__guide">Size guide</a>
                <?php endif; ?>
            </div>
            <div class="opt__values" role="radiogroup" aria-label="<?php echo e($opt['name']); ?>">
                <?php $__currentLoopData = $opt['values']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(($opt['type'] ?? '') === 'color'): ?>
                        <button type="button" class="swatch" data-opt="<?php echo e($opt['name']); ?>" data-val="<?php echo e($v['label']); ?>" title="<?php echo e($v['label']); ?>" aria-label="<?php echo e($v['label']); ?>" style="--c:<?php echo e($v['hex'] ?? '#888'); ?>"><i></i></button>
                    <?php else: ?>
                        <button type="button" class="opt-btn" data-opt="<?php echo e($opt['name']); ?>" data-val="<?php echo e($v['label']); ?>"><?php echo e($v['label']); ?></button>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <input type="hidden" name="variant" value="">
    <?php $__errorArgs = ['variant'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="error-text"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<?php /**PATH C:\go-hiking\resources\views/components/variant-picker.blade.php ENDPATH**/ ?>