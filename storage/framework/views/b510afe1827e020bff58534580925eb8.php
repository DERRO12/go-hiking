<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Orders']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Orders']); ?>
    <div class="page-title"><div><h1>Orders &amp; bookings</h1><p><?php echo e($orders->total()); ?> total</p></div></div>
    <form class="toolbar" method="GET">
        <input class="input" name="q" value="<?php echo e(request('q')); ?>" placeholder="Order #, name or phone">
        <select name="payment_status" class="select" onchange="this.form.submit()">
            <option value="">Any payment</option>
            <?php $__currentLoopData = ['unpaid' => 'Unpaid', 'paid' => 'Paid', 'failed' => 'Failed', 'refunded' => 'Refunded']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('payment_status') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="status" class="select" onchange="this.form.submit()">
            <option value="">Any status</option>
            <?php $__currentLoopData = \App\Models\Order::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('status') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="kind" class="select" onchange="this.form.submit()">
            <option value="">Any type</option>
            <?php $__currentLoopData = ['gear' => 'Gear', 'rental' => 'Hire', 'trip' => 'Trips', 'campsite' => 'Campsites']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('kind') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button class="btn btn--ghost">Filter</button>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Club</th><th>Payment</th><th>Status</th><th>ETA</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><a href="<?php echo e(route('admin.orders.show', $o)); ?>" style="font-weight:700"><?php echo e($o->number); ?></a><br><small class="muted"><?php echo e($o->created_at->format('j M, H:i')); ?></small></td>
                        <td><?php echo e($o->customer_name); ?><br><small class="muted"><?php echo e($o->customer_phone); ?></small></td>
                        <td><?php echo e(Str::limit($o->items->map(fn ($i) => $i->quantity.'× '.$i->name)->implode(', '), 50)); ?></td>
                        <td style="white-space:nowrap"><?php echo e(ugx($o->total)); ?><?php if($o->discount): ?><br><small class="muted">−<?php echo e(ugx($o->discount)); ?></small><?php endif; ?></td>
                        <td><?php echo e($o->club?->name ?? '–'); ?></td>
                        <td><span class="pill <?php echo e($o->isPaid() ? 'pill--ok' : 'pill--warn'); ?>"><?php echo e(ucfirst($o->payment_status)); ?></span><br><small class="muted"><?php echo e($o->payment_method); ?></small></td>
                        <td><span class="pill"><?php echo e($o->status_label); ?></span></td>
                        <td class="mono"><?php echo e($o->expected_delivery?->format('j M') ?? '–'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" class="muted" style="text-align:center;padding:40px">No orders found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php echo e($orders->links('partials.pagination')); ?>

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
<?php /**PATH C:\go-hiking\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>