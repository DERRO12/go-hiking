<?php if (isset($component)) { $__componentOriginalfefb4fd9b7004fa65f70c415ac76903e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.site','data' => ['title' => $product->name,'description' => $product->summary,'ogImage' => $product->image_url]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->name),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->summary),'og-image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->image_url)]); ?>
    <?php
        $images = array_values(array_filter(array_merge([$product->image_url], $product->gallery_urls)));
        $tab = $product->is_for_sale ? 'buy' : 'hire';
    ?>
    <div class="wrap">
        <div class="pdp">
            <div class="pdp__gallery" data-gallery>
                <div class="media pdp__main">
                    <?php if($images): ?>
                        <img src="<?php echo e($images[0]); ?>" alt="<?php echo e($product->name); ?>" data-gallery-main>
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
                </div>
                <?php if(count($images) > 1): ?>
                    <div class="pdp__thumbs">
                        <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" data-gallery-thumb="<?php echo e($img); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => $i === 0]); ?>"><img src="<?php echo e($img); ?>" alt=""></button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div>
                <div class="crumbs" style="color:var(--muted)"><a href="<?php echo e(route('shop')); ?>">Shop</a><?php if($product->category): ?> / <a href="<?php echo e(route('shop', ['category' => $product->category->slug])); ?>"><?php echo e($product->category->name); ?></a><?php endif; ?></div>
                <h1><?php echo e($product->name); ?></h1>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <?php if($product->brand): ?><span class="tag tag--ghost"><?php echo e($product->brand); ?></span><?php endif; ?>
                    <?php if($product->level): ?><span class="tag tag--ghost"><?php echo e(ucfirst($product->level)); ?></span><?php endif; ?>
                    <?php if($product->is_rentable): ?><span class="tag tag--pine">Available to hire</span><?php endif; ?>
                </div>
                <?php if($product->summary): ?><p class="muted" style="font-size:17px;margin-top:18px"><?php echo e($product->summary); ?></p><?php endif; ?>

                <div class="pdp__box" data-tabs>
                    <?php if($product->is_for_sale && $product->is_rentable): ?>
                        <div class="pdp__tabs">
                            <button type="button" class="is-active" data-tab="buy">Buy · <?php echo e(ugx($product->price)); ?></button>
                            <button type="button" data-tab="hire">Hire · <?php echo e(ugx($product->rent_price_per_day)); ?>/day</button>
                        </div>
                    <?php endif; ?>

                    <?php if($product->is_for_sale): ?>
                        <div data-panel="buy" class="grid" style="gap:16px">
                            <?php
                                $hasV = $product->hasVariants();
                                [$minP, $maxP] = $product->priceRange();
                            ?>
                            <div class="pdp__price" style="margin:0"><span data-v-price><?php echo e($hasV && $minP !== $maxP ? 'From '.ugx($minP) : ugx($product->price)); ?></span> <s data-v-compare <?php if(! ($product->compare_price > $product->price)): ?> hidden <?php endif; ?>><?php echo e(ugx($product->compare_price)); ?></s> <?php if($product->compare_price > $product->price && ! $hasV): ?><span class="tag tag--ember">Save <?php echo e($product->discount_percent); ?>%</span><?php endif; ?></div>
                            <div class="eta">
                                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $product->availability === 'in_stock' ? 'truck' : 'ship']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->availability === 'in_stock' ? 'truck' : 'ship')]); ?>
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
                                <div>
                                    <b data-v-avail><?php echo e($product->availability_label); ?></b>
                                    <span data-v-eta data-lead="<?php echo e($product->lead_time_days); ?>" <?php if($product->availability === 'out_of_stock' && ! $hasV): ?> hidden <?php endif; ?>>
                                        Order today, expected by <b style="display:inline" data-v-date><?php echo e($product->expectedDelivery()->format('l j M')); ?></b>
                                    </span>
                                </div>
                            </div>
                            <?php if($product->availability !== 'out_of_stock' || $hasV): ?>
                                <form method="POST" action="<?php echo e(route('cart.add')); ?>" class="grid" style="gap:12px">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="kind" value="gear"><input type="hidden" name="id" value="<?php echo e($product->id); ?>">
                                    <?php if($hasV): ?>
                                        <?php if (isset($component)) { $__componentOriginald3dae08b25edfea620a1ed9881eb12f1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald3dae08b25edfea620a1ed9881eb12f1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.variant-picker','data' => ['product' => $product,'mode' => 'buy']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('variant-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product),'mode' => 'buy']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald3dae08b25edfea620a1ed9881eb12f1)): ?>
<?php $attributes = $__attributesOriginald3dae08b25edfea620a1ed9881eb12f1; ?>
<?php unset($__attributesOriginald3dae08b25edfea620a1ed9881eb12f1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald3dae08b25edfea620a1ed9881eb12f1)): ?>
<?php $component = $__componentOriginald3dae08b25edfea620a1ed9881eb12f1; ?>
<?php unset($__componentOriginald3dae08b25edfea620a1ed9881eb12f1); ?>
<?php endif; ?>
                                    <?php elseif(! empty($product->specs['Sizes'])): ?>
                                        <div class="field"><label>Size</label>
                                            <select name="size" class="select"><?php $__currentLoopData = explode(',', $product->specs['Sizes']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e(trim($s)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                                        </div>
                                    <?php endif; ?>
                                    <div style="display:flex;gap:10px">
                                        <div class="stepper" data-stepper><button type="button" data-step="-1">−</button><input type="number" name="qty" value="1" min="1" max="20"><button type="button" data-step="1">+</button></div>
                                        <button class="btn btn--ember" style="flex:1" data-v-buy><span>Add to bag</span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'bag']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bag']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                                    </div>
                                    <div class="wa-row">
                                        <button name="buy_now" value="1" class="btn btn--ghost" data-v-buy><span>Buy now</span></button>
                                        <a data-v-wa href="<?php echo e(wa_link('Hi, I would like to order '.$product->name.' ('.ugx($product->price).'). '.route('product', $product))); ?>" target="_blank" rel="noopener" class="btn btn--wa"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span>Order on WhatsApp</span></a>
                                    </div>
                                </form>
                            <?php else: ?>
                                <a href="<?php echo e(wa_link('Hi, please notify me when '.$product->name.' is back.')); ?>" class="btn btn--wa" target="_blank" rel="noopener"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span>Notify me on WhatsApp</span></a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if($product->is_rentable): ?>
                        <div data-panel="hire" id="hire" <?php if($product->is_for_sale): ?> hidden <?php endif; ?>>
                            <form method="POST" action="<?php echo e(route('cart.add')); ?>" class="grid" style="gap:14px" data-estimate="<?php echo e($product->rent_price_per_day); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="kind" value="rental"><input type="hidden" name="id" value="<?php echo e($product->id); ?>">
                                <div class="pdp__price" style="margin:0;font-size:26px"><span data-v-rent><?php echo e(ugx($product->rent_price_per_day)); ?></span> <span class="muted" style="font-size:15px;font-family:var(--sans)">per day</span></div>
                                <?php if($product->hasVariants()): ?><?php if (isset($component)) { $__componentOriginald3dae08b25edfea620a1ed9881eb12f1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald3dae08b25edfea620a1ed9881eb12f1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.variant-picker','data' => ['product' => $product,'mode' => 'hire']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('variant-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product),'mode' => 'hire']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald3dae08b25edfea620a1ed9881eb12f1)): ?>
<?php $attributes = $__attributesOriginald3dae08b25edfea620a1ed9881eb12f1; ?>
<?php unset($__attributesOriginald3dae08b25edfea620a1ed9881eb12f1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald3dae08b25edfea620a1ed9881eb12f1)): ?>
<?php $component = $__componentOriginald3dae08b25edfea620a1ed9881eb12f1; ?>
<?php unset($__componentOriginald3dae08b25edfea620a1ed9881eb12f1); ?>
<?php endif; ?><?php endif; ?>
                                <div class="form-grid">
                                    <div class="field"><label>Pick-up</label><input type="date" name="start" class="input" min="<?php echo e(today()->toDateString()); ?>" value="<?php echo e(today()->next('Friday')->toDateString()); ?>" required></div>
                                    <div class="field"><label>Return</label><input type="date" name="end" class="input" min="<?php echo e(today()->addDay()->toDateString()); ?>" value="<?php echo e(today()->next('Friday')->addDays(2)->toDateString()); ?>" required></div>
                                </div>
                                <div style="display:flex;gap:10px;align-items:center">
                                    <div class="stepper" data-stepper><button type="button" data-step="-1">−</button><input type="number" name="qty" value="1" min="1" max="<?php echo e(max(1, $product->rent_units ?: 10)); ?>"><button type="button" data-step="1">+</button></div>
                                    <div class="estimate" style="flex:1;justify-content:flex-end;gap:10px">Hire total <b data-estimate-out></b></div>
                                </div>
                                <?php if($product->rent_deposit): ?><p class="muted" style="font-size:13.5px;margin:0">+ <?php echo e(ugx($product->rent_deposit)); ?> refundable deposit per item, returned when the gear comes back.</p><?php endif; ?>
                                <button class="btn btn--ember"><span>Reserve for these dates</span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>

                <ul class="ticks" style="margin-bottom:28px">
                    <li>Pay with MTN / Airtel Mobile Money or card</li>
                    <?php if((int) setting('free_delivery_over', 200000)): ?><li>Free Kampala delivery on orders over <?php echo e(ugx((int) setting('free_delivery_over', 200000))); ?>, or pick up free</li><?php endif; ?>
                    <?php if((int) setting('returns_days', 30)): ?><li>Returns within <?php echo e(setting('returns_days', 30)); ?> days on unused gear</li><?php endif; ?>
                    <?php if($product->condition === 'used'): ?><li>Second Life: pre-loved, checked and cleaned by our team</li><?php endif; ?>
                    <li>SMS updates from order to pick-up</li>
                    <li>Club members: apply your club code at checkout</li>
                </ul>

                <?php if($product->description): ?>
                    <h3 class="block-title" style="font-size:26px;margin-top:36px">About this gear</h3>
                    <div class="prose"><?php echo $product->description; ?></div>
                <?php endif; ?>

                <?php if($product->specs): ?>
                    <h3 class="block-title" style="font-size:26px;margin-top:36px">Specs</h3>
                    <table class="specs">
                        <?php $__currentLoopData = $product->specs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td><?php echo e($k); ?></td><td><?php echo e($v); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <?php if($related->count()): ?>
            <section class="section">
                <div class="section-head"><div><span class="eyebrow">Pairs well with</span><h2 style="font-size:clamp(30px,3.6vw,48px)">Complete the <span class="serif">kit</span></h2></div></div>
                <div class="grid grid--4">
                    <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $p]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($p)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php else: ?>
            <div style="height:100px"></div>
        <?php endif; ?>
    </div>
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
<?php /**PATH C:\go-hiking\resources\views/site/product.blade.php ENDPATH**/ ?>