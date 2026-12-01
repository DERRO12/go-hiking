<?php if (isset($component)) { $__componentOriginalfefb4fd9b7004fa65f70c415ac76903e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.site','data' => ['title' => 'Order '.$order->number,'inlineErrors' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Order '.$order->number),'inline-errors' => true]); ?>
    <?php
        $flow = ['pending' => 'Order placed', 'confirmed' => 'Payment confirmed', 'ordered' => 'Ordered from supplier', 'in_transit' => 'On its way to Kampala', 'ready' => 'Ready for pick-up / delivery', 'completed' => 'Completed'];
        $hasGear = in_array('gear', $order->kinds());
        if (! $hasGear) { $flow = ['pending' => 'Booking placed', 'confirmed' => 'Payment confirmed', 'completed' => 'Trip done']; }
        $keys = array_keys($flow);
        $idx = array_search($order->status, $keys);
        $links = $order->groupLinks();
    ?>
    <div class="wrap cart-layout">
        <div>
            <span class="eyebrow">Order <?php echo e($order->number); ?></span>
            <h1 style="font-size:clamp(36px,4.6vw,60px);letter-spacing:-.04em;margin:12px 0 14px">
                <?php if($order->isPaid()): ?> Thank you, <span class="serif"><?php echo e(Str::before($order->customer_name, ' ')); ?>.</span>
                <?php else: ?> One step left: <span class="serif">payment</span>
                <?php endif; ?>
            </h1>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:28px">
                <span class="status-pill status-pill--<?php echo e($order->isPaid() ? 'paid' : 'unpaid'); ?>"><?php echo e($order->isPaid() ? 'Paid' : 'Awaiting payment'); ?></span>
                <?php if($order->status !== 'pending'): ?><span class="status-pill"><?php echo e($order->status_label); ?></span><?php endif; ?>
                <?php if($order->expected_delivery && $hasGear): ?><span class="status-pill">Expected <?php echo e($order->expected_delivery->format('D j M')); ?></span><?php endif; ?>
            </div>

            <?php $__errorArgs = ['payment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="flash flash--error" style="position:static;margin-bottom:20px"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <?php $__currentLoopData = $order->joiningDetails(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="joining" style="margin-bottom:24px">
                    <div class="joining__head">
                        <span class="eyebrow"><?php echo e($d['kind'] === 'trip' ? 'Your trip' : 'Your stay'); ?><?php if(isset($d['date'])): ?> · <?php echo e($d['date']); ?><?php endif; ?></span>
                        <h3><?php echo e($d['name']); ?></h3>
                    </div>
                    <?php if(isset($d['link'])): ?>
                        <a href="<?php echo e($d['link']); ?>" target="_blank" rel="noopener" class="group-link">
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>
                            <div style="flex:1"><b>Join the WhatsApp group</b><br><small class="muted">Meeting updates, lifts and photos are shared here.</small></div>
                            <span class="btn btn--wa btn--sm">Join</span>
                        </a>
                    <?php endif; ?>
                    <div class="joining__facts">
                        <?php if(isset($d['meeting_point'])): ?><div><small>Meeting point</small><b><?php echo e($d['meeting_point']); ?></b><?php if(isset($d['map'])): ?><a href="<?php echo e($d['map']); ?>" target="_blank" rel="noopener" class="link-arrow" style="font-size:13px;margin-top:4px">Open map <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-ur']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-ur']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a><?php endif; ?></div><?php endif; ?>
                        <?php if(isset($d['departure_time'])): ?><div><small>Departure</small><b><?php echo e($d['departure_time']); ?></b></div><?php endif; ?>
                        <?php if(isset($d['return_time'])): ?><div><small>Back</small><b><?php echo e($d['return_time']); ?></b></div><?php endif; ?>
                        <?php if(! empty($d['guide'])): ?><div><small>Trip leader</small><b><?php echo e($d['guide']); ?></b></div><?php endif; ?>
                    </div>
                    <?php if(isset($d['info'])): ?><div class="joining__info"><?php echo nl2br(e($d['info'])); ?></div><?php endif; ?>
                    <?php if(! empty($d['gear_list'])): ?>
                        <details class="joining__pack"><summary>What to bring (<?php echo e(count($d['gear_list'])); ?> items)</summary><ul class="ticks" style="margin-top:12px"><?php $__currentLoopData = $d['gear_list']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($g); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul><a href="<?php echo e(route('rentals')); ?>" class="link-arrow" style="margin-top:12px;font-size:14px">Hire what you're missing <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a></details>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if(! $order->isPaid() && $order->status !== 'cancelled'): ?>
                <div class="pay-box" style="margin-bottom:28px">
                    <h3 style="font-size:22px">Pay <?php echo e(ugx($order->total)); ?></h3>
                    <?php if(setting('momo_mtn_number') || setting('momo_airtel_number')): ?>
                        <p class="muted" style="margin:0">Send Mobile Money to one of these numbers using <b><?php echo e($order->number); ?></b> as the reason, then tap "I've paid" to send us the confirmation.</p>
                        <div class="momo">
                            <?php if(setting('momo_mtn_number')): ?><div><small>MTN MoMo</small><b><?php echo e(setting('momo_mtn_number')); ?></b></div><?php endif; ?>
                            <?php if(setting('momo_airtel_number')): ?><div><small>Airtel Money</small><b><?php echo e(setting('momo_airtel_number')); ?></b></div><?php endif; ?>
                        </div>
                        <?php if(setting('momo_account_name')): ?><small class="muted">Registered name: <?php echo e(setting('momo_account_name')); ?></small><?php endif; ?>
                        <a href="<?php echo e(wa_link('Hi, I have paid '.ugx($order->total).' for order '.$order->number.'. Name: '.$order->customer_name)); ?>" target="_blank" rel="noopener" class="btn btn--wa"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span>I've paid, send confirmation</span></a>
                    <?php endif; ?>
                    <?php if($gateways): ?>
                        <form method="POST" action="<?php echo e(route('orders.pay', [$order, 'token' => request('token')])); ?>" style="display:flex;gap:10px;flex-wrap:wrap">
                            <?php echo csrf_field(); ?>
                            <?php $__currentLoopData = $gateways; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button name="payment_method" value="<?php echo e($k); ?>" class="btn btn--ember"><span>Pay online · <?php echo e(ucfirst($k)); ?></span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </form>
                    <?php endif; ?>
                    <small class="muted">Your WhatsApp group link and confirmation SMS are sent as soon as payment is confirmed.</small>
                </div>
            <?php endif; ?>

            <h3 class="block-title" style="font-size:24px">Progress</h3>
            <div class="timeline">
                <?php $__currentLoopData = $flow; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ($i = $loop->index); ?>
                    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['tl', 'done' => $idx !== false && $i < $idx || ($order->status === 'completed'), 'now' => $i === $idx && $order->status !== 'completed']); ?>">
                        <i><?php if(($idx !== false && $i < $idx) || $order->status === 'completed'): ?><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><?php endif; ?></i>
                        <div><b><?php echo e($label); ?></b><?php if($k === 'confirmed' && $order->paid_at): ?><small><?php echo e($order->paid_at->format('j M, H:i')); ?></small><?php elseif($k === 'pending'): ?><small><?php echo e($order->created_at->format('j M, H:i')); ?></small><?php endif; ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php if($order->status === 'cancelled'): ?><p class="error-text">This order was cancelled.</p><?php endif; ?>
        </div>

        <aside class="summary">
            <h3>Details</h3>
            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="sum-row" style="gap:16px"><span><?php echo e($i->quantity); ?> × <?php echo e($i->name); ?><br><small class="muted"><?php echo e($i->meta['detail'] ?? ''); ?></small></span><span style="white-space:nowrap"><?php echo e(ugx($i->line_total)); ?></span></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="sum-row" style="border-top:1px solid var(--line);padding-top:12px"><span>Subtotal</span><span><?php echo e(ugx($order->subtotal)); ?></span></div>
            <?php if($order->discount): ?><div class="sum-row"><span>Discount <?php if($order->discountCode): ?>(<?php echo e($order->discountCode->code); ?>)<?php endif; ?></span><span class="disc">−<?php echo e(ugx($order->discount)); ?></span></div><?php endif; ?>
            <?php if($order->deposit): ?><div class="sum-row"><span>Deposits</span><span><?php echo e(ugx($order->deposit)); ?></span></div><?php endif; ?>
            <?php if($order->delivery_fee): ?><div class="sum-row"><span>Delivery</span><span><?php echo e(ugx($order->delivery_fee)); ?></span></div><?php endif; ?>
            <div class="sum-row total"><span>Total</span><span><?php echo e(ugx($order->total)); ?></span></div>
            <div class="trust">
                <span><?php echo e($order->customer_name); ?> · <?php echo e($order->customer_phone); ?></span>
                <?php if($order->delivery_address): ?><span><?php echo e($order->delivery_address); ?></span><?php endif; ?>
            </div>
            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('register')); ?>" class="btn btn--ghost btn--block"><span>Create an account to track orders</span></a>
            <?php endif; ?>
            <a href="<?php echo e(wa_link('Hi, question about order '.$order->number)); ?>" target="_blank" rel="noopener" class="link-arrow" style="justify-self:start">Questions? WhatsApp us <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
        </aside>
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
<?php /**PATH C:\go-hiking\resources\views/site/order.blade.php ENDPATH**/ ?>