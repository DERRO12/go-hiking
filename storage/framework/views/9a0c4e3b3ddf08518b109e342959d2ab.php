<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'SMS']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'SMS']); ?>
    <div class="page-title"><div><h1>SMS</h1><p>Sent through EgoSMS with the credentials in Settings.</p></div><span class="pill <?php echo e($enabled ? 'pill--ok' : 'pill--warn'); ?>"><?php echo e($enabled ? 'EgoSMS connected' : 'SMS not configured'); ?></span></div>
    <div class="grid g11" style="align-items:start">
        <div class="card">
            <h3>Send a message</h3>
            <form method="POST" action="<?php echo e(route('admin.sms.send')); ?>" class="form">
                <?php echo csrf_field(); ?>
                <div class="f c6"><label>Send to</label>
                    <select name="audience" class="select" data-audience>
                        <option value="single">One number</option>
                        <option value="trip">Everyone booked on a trip</option>
                        <option value="customers">All registered customers</option>
                    </select>
                </div>
                <div class="f c6" data-for-audience="single"><label>Phone</label><input name="to" class="input" placeholder="0772 000000"></div>
                <div class="f c6" data-for-audience="trip"><label>Trip</label>
                    <select name="trip_id" class="select"><?php $__currentLoopData = \App\Models\Trip::orderByDesc('start_date')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>"><?php echo e($t->title); ?> <?php echo e($t->start_date ? '· '.$t->start_date->format('j M') : ''); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                </div>
                <div class="f"><label>Message</label><textarea name="message" class="textarea" maxlength="459" data-sms-count="#smscount" required></textarea><small id="smscount"></small></div>
                <div class="f"><button class="btn btn--ember" <?php if(! $enabled): echo 'disabled'; endif; ?>><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>Send</button><?php if (! ($enabled)): ?><small>Add EgoSMS details in <a href="<?php echo e(route('admin.settings')); ?>#sms" style="text-decoration:underline">Settings</a> first.</small><?php endif; ?></div>
            </form>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>To</th><th>Message</th><th>Status</th><th>When</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr><td class="mono"><?php echo e($l->to); ?></td><td><?php echo e(Str::limit($l->message, 70)); ?><?php if($l->status !== 'sent' && $l->response): ?><br><small class="muted"><?php echo e(Str::limit($l->response, 80)); ?></small><?php endif; ?></td><td><span class="pill <?php echo e($l->status === 'sent' ? 'pill--ok' : ($l->status === 'skipped' ? 'pill--off' : 'pill--warn')); ?>"><?php echo e($l->status); ?></span></td><td class="mono"><?php echo e($l->created_at->format('j M H:i')); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="muted" style="text-align:center;padding:30px">No messages yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php echo e($logs->links('partials.pagination')); ?>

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
<?php /**PATH C:\go-hiking\resources\views/admin/sms.blade.php ENDPATH**/ ?>