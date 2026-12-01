<?php if (isset($component)) { $__componentOriginalfefb4fd9b7004fa65f70c415ac76903e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.site','data' => ['title' => 'My dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'My dashboard']); ?>
    <div class="wrap acct">
        <div class="acct__head">
            <div>
                <span class="eyebrow">Dashboard</span>
                <h1 style="margin-top:10px">Hey <?php echo e(Str::before($user->name, ' ')); ?>, <span class="serif">ready to go?</span></h1>
            </div>
            <div class="acct-nav">
                <a href="<?php echo e(route('account.profile')); ?>" class="btn btn--ghost btn--sm"><span>Profile</span></a>
                <?php if($user->isAdmin()): ?><a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn--sm"><span>Admin</span></a><?php endif; ?>
                <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="btn btn--ghost btn--sm"><span>Log out</span></button></form>
            </div>
        </div>

        <div class="kpis">
            <div class="kpi kpi--dark"><small>Upcoming adventures</small><b><?php echo e($upcoming->count()); ?></b></div>
            <div class="kpi"><small>Orders</small><b><?php echo e($orders->count()); ?></b></div>
            <div class="kpi"><small>Active hires</small><b><?php echo e($activeRentals->count()); ?></b></div>
            <div class="kpi"><small>Total spent</small><b style="font-size:24px"><?php echo e(ugx($spent)); ?></b></div>
        </div>

        <div class="acct-grid">
            <div class="grid" style="gap:20px">
                <div class="panel">
                    <h3>Orders &amp; bookings</h3>
                    <?php if($orders->count()): ?>
                        <div class="table-wrap">
                            <table class="table">
                                <thead><tr><th>Order</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
                                <tbody>
                                    <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><b><?php echo e($o->number); ?></b><br><small class="muted"><?php echo e($o->created_at->format('j M Y')); ?></small></td>
                                            <td><?php echo e(Str::limit($o->items->pluck('name')->implode(', '), 46)); ?></td>
                                            <td style="white-space:nowrap"><?php echo e(ugx($o->total)); ?></td>
                                            <td><span class="status-pill status-pill--<?php echo e($o->isPaid() ? 'paid' : 'unpaid'); ?>"><?php echo e($o->isPaid() ? $o->status_label : 'Unpaid'); ?></span></td>
                                            <td><a href="<?php echo e(route('orders.show', $o)); ?>" class="link-arrow" style="font-size:13px">View</a></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="muted">No orders yet. Your first piece of gear is waiting.</p>
                        <a href="<?php echo e(route('shop')); ?>" class="btn btn--sm"><span>Shop gear</span></a>
                    <?php endif; ?>
                </div>

                <?php if($activeRentals->count()): ?>
                    <div class="panel">
                        <h3>Gear on hire</h3>
                        <?php $__currentLoopData = $activeRentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="sum-row" style="padding:10px 0;border-bottom:1px solid var(--line)"><span><b><?php echo e($r->name); ?></b> × <?php echo e($r->quantity); ?></span><span class="muted">Return by <?php echo e($r->end_date->format('D j M')); ?></span></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="grid" style="gap:20px;align-content:start">
                <div class="panel" style="background:var(--ink);color:var(--bone);border:0">
                    <h3>Your trip groups</h3>
                    <?php $__empty_1 = true; $__currentLoopData = $groupLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e($l['link']); ?>" target="_blank" rel="noopener" class="hire-row" style="grid-template-columns:40px 1fr auto;margin-bottom:8px">
                            <span style="width:40px;height:40px;border-radius:50%;background:#1f7a4a;display:grid;place-items:center"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'whatsapp','style' => 'width:20px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'whatsapp','style' => 'width:20px']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
                            <b style="font-size:15px"><?php echo e($l['name']); ?></b>
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-ur','style' => 'width:18px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-ur','style' => 'width:18px']); ?>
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
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p style="color:var(--sage);margin:0">Book a trip and its WhatsApp group appears here once you've paid.</p>
                    <?php endif; ?>
                </div>

                <div class="panel">
                    <h3>Upcoming</h3>
                    <?php $__empty_1 = true; $__currentLoopData = $upcoming; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div style="display:flex;gap:14px;align-items:center;padding:10px 0;border-bottom:1px solid var(--line)">
                            <div class="t-card__date" style="background:var(--bone)"><b style="font-size:20px"><?php echo e($u->start_date?->format('d') ?? '–'); ?></b><span><?php echo e($u->start_date?->format('M')); ?></span></div>
                            <div><b><?php echo e($u->name); ?></b><br><small class="muted"><?php echo e($u->quantity); ?> <?php echo e($u->kind === 'campsite' ? 'pitch(es)' : 'seat(s)'); ?></small></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="muted" style="margin:0 0 12px">Nothing booked yet.</p>
                    <?php endif; ?>
                </div>

                <?php if($suggested->count()): ?>
                    <div class="panel">
                        <h3>Coming up</h3>
                        <?php $__currentLoopData = $suggested; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('trip', $t)); ?>" style="display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid var(--line)"><span><b><?php echo e($t->title); ?></b><br><small class="muted"><?php echo e($t->start_date?->format('j M')); ?></small></span><span style="white-space:nowrap"><?php echo e(ugx($t->price)); ?></span></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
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
<?php /**PATH C:\go-hiking\resources\views/account/dashboard.blade.php ENDPATH**/ ?>