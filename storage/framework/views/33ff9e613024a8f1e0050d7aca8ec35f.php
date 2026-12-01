<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard']); ?>
    <div class="page-title">
        <div><h1>Good <?php echo e(now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening')); ?>, <?php echo e(Str::before(auth()->user()->name, ' ')); ?></h1><p>Here's how the shop and trips are doing.</p></div>
        <div style="display:flex;gap:8px"><a href="<?php echo e(route('admin.resource.create', 'products')); ?>" class="btn btn--ghost"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Gear</a><a href="<?php echo e(route('admin.resource.create', 'trips')); ?>" class="btn btn--ember"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Trip</a></div>
    </div>

    <?php if(! $smsReady): ?>
        <div class="notice"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'sms']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'sms']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>SMS is off. Customers won't get confirmations or WhatsApp group links by SMS until you add your EgoSMS details. <a href="<?php echo e(route('admin.settings')); ?>#sms">Open SMS settings</a></div>
    <?php endif; ?>
    <?php if($lowSetup): ?>
        <div class="notice"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>Add your WhatsApp order number so "Order on WhatsApp" buttons work. <a href="<?php echo e(route('admin.settings')); ?>#social">Open settings</a></div>
    <?php endif; ?>

    <div class="grid g4" style="margin-bottom:16px">
        <div class="card kpi kpi--dark"><small>Revenue this month</small><b><?php echo e(ugx($revenueMonth)); ?></b><span><?php echo e(ugx($revenue)); ?> all time</span></div>
        <div class="card kpi"><small>Orders</small><b><?php echo e($ordersCount); ?></b><span><?php echo e($pendingCount); ?> awaiting payment</span></div>
        <div class="card kpi"><small>Pre-orders in progress</small><b><?php echo e($preorders); ?></b><span>paid, not yet delivered</span></div>
        <div class="card kpi"><small>Commission owed</small><b><?php echo e(ugx($commissionDue)); ?></b><span><a href="<?php echo e(route('admin.commissions')); ?>" style="text-decoration:underline">to partner clubs</a></span></div>
    </div>

    <div class="grid g2" style="margin-bottom:16px">
        <div class="card">
            <h3>Paid revenue, last 30 days</h3>
            <?php ($max = max(1, $chart->max('value'))); ?>
            <div class="chart">
                <?php $__currentLoopData = $chart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bar" style="height:<?php echo e(max(1, round($d['value'] / $max * 100))); ?>%" data-tip="<?php echo e($d['date']); ?> · <?php echo e(ugx($d['value'])); ?>"></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="chart-x"><span><?php echo e($chart->first()['date']); ?></span><span><?php echo e($chart->last()['date']); ?></span></div>
        </div>
        <div class="card">
            <h3>Sales mix</h3>
            <?php ($mixTotal = max(1, $mix->sum())); ?>
            <div class="mix">
                <?php $__currentLoopData = ['gear' => 'Gear', 'rental' => 'Hire', 'trip' => 'Trips', 'campsite' => 'Campsites']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="mix-row"><span><?php echo e($label); ?></span><span class="track"><i style="width:<?php echo e(round(($mix[$k] ?? 0) / $mixTotal * 100)); ?>%"></i></span><span class="mono" style="text-align:right"><?php echo e(ugx($mix[$k] ?? 0)); ?></span></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:22px;padding-top:16px;border-top:1px solid var(--line)">
                <span class="muted"><?php echo e($customers); ?> customers · <?php echo e($subscribers); ?> subscribers</span>
                <?php if($unread): ?><a href="<?php echo e(route('admin.resource.index', 'contact_messages')); ?>" style="font-weight:700;color:var(--ember)"><?php echo e($unread); ?> new enquiries</a><?php endif; ?>
            </div>
        </div>
    </div>

    <div class="grid g2">
        <div class="card" style="padding:0">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:20px 22px 6px"><h3 style="margin:0">Latest orders</h3><a href="<?php echo e(route('admin.orders')); ?>" class="btn btn--ghost btn--sm">All orders</a></div>
            <table>
                <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><a href="<?php echo e(route('admin.orders.show', $o)); ?>" style="font-weight:700"><?php echo e($o->number); ?></a><br><small class="muted"><?php echo e($o->created_at->diffForHumans()); ?></small></td>
                            <td><?php echo e($o->customer_name); ?><br><small class="muted"><?php echo e($o->customer_phone); ?></small></td>
                            <td style="white-space:nowrap"><?php echo e(ugx($o->total)); ?></td>
                            <td><span class="pill <?php echo e($o->isPaid() ? 'pill--ok' : 'pill--warn'); ?>"><?php echo e(ucfirst($o->payment_status)); ?></span></td>
                            <td><span class="pill"><?php echo e($o->status_label); ?></span></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="muted" style="text-align:center;padding:30px">No orders yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="grid" style="align-content:start">
            <div class="card">
                <h3>Upcoming trips</h3>
                <?php $__empty_1 = true; $__currentLoopData = $upcomingTrips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php ($booked = $t->bookedSeats()); ?>
                    <div class="list-row"><span><a href="<?php echo e(route('admin.resource.edit', ['trips', $t->id])); ?>" style="font-weight:700"><?php echo e($t->title); ?></a><br><small class="muted"><?php echo e($t->start_date->format('D j M')); ?> <?php if (! ($t->whatsapp_group_link)): ?>· <span style="color:var(--clay)">no WhatsApp link</span><?php endif; ?></small></span><span class="mono"><?php echo e($booked); ?>/<?php echo e($t->capacity); ?></span></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="muted">No dated trips coming up.</p>
                <?php endif; ?>
            </div>
            <div class="card">
                <h3>Best sellers</h3>
                <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="list-row"><span><?php echo e($p->name); ?><br><small class="muted"><?php echo e($p->qty); ?> sold</small></span><span class="mono"><?php echo e(ugx($p->total)); ?></span></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="muted">Sales will show here.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3)): ?>
<?php $attributes = $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3; ?>
<?php unset($__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc8c9fd5d7827a77a31381de67195f0c3)): ?>
<?php $component = $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3; ?>
<?php unset($__componentOriginalc8c9fd5d7827a77a31381de67195f0c3); ?>
<?php endif; ?>
<?php /**PATH C:\go-hiking\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>