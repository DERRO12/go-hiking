<?php if (isset($component)) { $__componentOriginalfefb4fd9b7004fa65f70c415ac76903e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.site','data' => ['title' => 'Your bag','inlineErrors' => true,'hideWa' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Your bag','inline-errors' => true,'hide-wa' => true]); ?>
    <div class="wrap cart-layout">
        <div>
            <span class="eyebrow">Your bag</span>
            <h1 style="font-size:clamp(38px,5vw,64px);letter-spacing:-.04em;margin:12px 0 24px">Ready to <span class="serif">head out?</span></h1>
            <?php if($lines): ?>
                <form method="POST" action="<?php echo e(route('cart.update')); ?>" id="cart-form"><?php echo csrf_field(); ?></form>
                <?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="cart-line">
                        <div class="media"><?php if($l['image']): ?><img src="<?php echo e($l['image']); ?>" alt=""><?php elseif($l['model'] instanceof \App\Models\Product): ?><?php if (isset($component)) { $__componentOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gear-art','data' => ['product' => $l['model']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gear-art'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($l['model'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f)): ?>
<?php $attributes = $__attributesOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f; ?>
<?php unset($__attributesOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f)): ?>
<?php $component = $__componentOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f; ?>
<?php unset($__componentOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f); ?>
<?php endif; ?><?php else: ?><?php if (isset($component)) { $__componentOriginal778bfc57818593d7c2175c8c33e9bdab = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal778bfc57818593d7c2175c8c33e9bdab = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.scene-art','data' => ['seed' => $l['model']->slug]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('scene-art'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['seed' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($l['model']->slug)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal778bfc57818593d7c2175c8c33e9bdab)): ?>
<?php $attributes = $__attributesOriginal778bfc57818593d7c2175c8c33e9bdab; ?>
<?php unset($__attributesOriginal778bfc57818593d7c2175c8c33e9bdab); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal778bfc57818593d7c2175c8c33e9bdab)): ?>
<?php $component = $__componentOriginal778bfc57818593d7c2175c8c33e9bdab; ?>
<?php unset($__componentOriginal778bfc57818593d7c2175c8c33e9bdab); ?>
<?php endif; ?><?php endif; ?></div>
                        <div>
                            <span class="kind"><?php echo e(['gear' => 'Gear · '.($l['model']->availability === 'preorder' ? 'pre-order' : 'in stock'), 'rental' => 'Hire', 'trip' => 'Trip', 'campsite' => 'Campsite'][$l['kind']]); ?></span>
                            <h3><?php echo e($l['name']); ?></h3>
                            <small><?php echo e($l['detail']); ?> <?php if(! empty($l['opts']['size'])): ?>· Size <?php echo e($l['opts']['size']); ?><?php endif; ?></small>
                            <?php if($l['deposit']): ?><small>Refundable deposit <?php echo e(ugx($l['deposit'])); ?></small><?php endif; ?>
                        </div>
                        <div class="cart-line__right">
                            <b><?php echo e(ugx($l['line_total'])); ?></b>
                            <div style="display:flex;gap:8px;align-items:center">
                                <div class="stepper" data-stepper style="height:40px"><button type="button" data-step="-1">−</button><input form="cart-form" type="number" name="qty[<?php echo e($l['key']); ?>]" value="<?php echo e($l['qty']); ?>" min="0" max="50" onchange="this.form.submit()"><button type="button" data-step="1">+</button></div>
                                <form method="POST" action="<?php echo e(route('cart.remove')); ?>"><?php echo csrf_field(); ?><input type="hidden" name="key" value="<?php echo e($l['key']); ?>"><button class="icon-btn" aria-label="Remove"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button></form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div style="display:flex;gap:12px;margin-top:24px;flex-wrap:wrap">
                    <a href="<?php echo e(route('shop')); ?>" class="link-arrow">Keep shopping <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a>
                    <a href="<?php echo e(route('rentals')); ?>" class="link-arrow">Add hire gear <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a>
                </div>
            <?php else: ?>
                <div class="empty"><h3>Your bag is empty</h3><p>Start with the essentials, or find a trip to join.</p><div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap"><a href="<?php echo e(route('shop')); ?>" class="btn"><span>Shop gear</span></a><a href="<?php echo e(route('trips')); ?>" class="btn btn--ghost"><span>Find a trip</span></a></div></div>
            <?php endif; ?>
        </div>

        <?php if($lines): ?>
            <aside class="summary">
                <h3>Summary</h3>
                <form method="POST" action="<?php echo e(route('cart.code')); ?>" class="code-form">
                    <?php echo csrf_field(); ?>
                    <input class="input" name="code" placeholder="Club or promo code" value="<?php echo e($code?->code); ?>" aria-label="Discount code">
                    <button class="btn btn--sm"><?php echo e($code ? 'Update' : 'Apply'); ?></button>
                </form>
                <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="error-text"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <?php if($code): ?>
                    <div class="eta" style="padding:10px 14px"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'percent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'percent']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><div><b><?php echo e($code->code); ?></b> <?php echo e($code->label()); ?><?php if($code->club): ?> · <?php echo e($code->club->name); ?><?php endif; ?></div></div>
                <?php endif; ?>
                <div class="sum-row"><span>Subtotal</span><span><?php echo e(ugx($subtotal)); ?></span></div>
                <?php if($discount): ?><div class="sum-row"><span>Discount</span><span class="disc">−<?php echo e(ugx($discount)); ?></span></div><?php endif; ?>
                <?php if($deposit): ?><div class="sum-row"><span>Hire deposits (refundable)</span><span><?php echo e(ugx($deposit)); ?></span></div><?php endif; ?>
                <div class="sum-row total"><span>Total</span><span><?php echo e(ugx($total)); ?></span></div>
                <a href="<?php echo e(route('checkout')); ?>" class="btn btn--ember btn--block"><span>Checkout</span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a>
                <?php ($waText = "Hi, I'd like to order:\n".collect($lines)->map(fn ($l) => '• '.$l['qty'].' × '.$l['name'].' ('.$l['detail'].') '.ugx($l['line_total']))->implode("\n")."\nTotal: ".ugx($total).($code ? "\nCode: ".$code->code : '')); ?>
                <a href="<?php echo e(wa_link($waText)); ?>" target="_blank" rel="noopener" class="btn btn--wa btn--block"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span>Send order on WhatsApp</span></a>
                <div class="trust">
                    <span>✓ MTN &amp; Airtel Mobile Money, cards</span>
                    <span>✓ SMS confirmation and tracking</span>
                    <span>✓ Trip WhatsApp group link sent after payment</span>
                </div>
            </aside>
        <?php endif; ?>
    </div>
    <div style="height:100px"></div>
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
<?php /**PATH C:\go-hiking\resources\views/site/cart.blade.php ENDPATH**/ ?>