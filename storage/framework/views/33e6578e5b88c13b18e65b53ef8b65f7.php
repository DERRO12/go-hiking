<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Settings']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Settings']); ?>
    <div class="page-title"><div><h1>Settings</h1><p>Everything here is stored in the database. Secrets (passwords and API keys) are encrypted and never shown again after saving.</p></div></div>
    <?php ($ids = ['Brand & contact' => 'brand', 'Shop & delivery' => 'shop', 'Google login' => 'google', 'Announcement' => 'home', 'WhatsApp & social' => 'social', 'SMS (EgoSMS)' => 'sms', 'Payments' => 'payments']); ?>
    <form method="POST" action="<?php echo e(route('admin.settings.save')); ?>" enctype="multipart/form-data" data-tabs>
        <?php echo csrf_field(); ?>
        <div class="tabs"><?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g => $fields): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button data-tab="<?php echo e($ids[$g]); ?>"><?php echo e($g); ?></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g => $fields): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card" data-panel="<?php echo e($ids[$g]); ?>">
                <?php if($g === 'SMS (EgoSMS)'): ?>
                    <p class="muted" style="margin-top:0">Get your username, password and sender ID from your <b>egosms.co</b> account. Customers receive an SMS when they pay (with their trip's WhatsApp group link), and you can send broadcasts from the SMS page.</p>
                <?php elseif($g === 'Google login'): ?>
                    <div class="muted" style="margin-top:0;line-height:1.7">
                        <b style="color:var(--ink)">How to get the keys (5 minutes):</b>
                        <ol style="margin:6px 0 14px;padding-left:20px">
                            <li>Open <a href="https://console.cloud.google.com/apis/credentials" target="_blank" rel="noopener" style="text-decoration:underline">Google Cloud Console → Credentials</a> and create a project (e.g. "Go Hiking").</li>
                            <li>Set up the <b>OAuth consent screen</b>: External, app name "<?php echo e(setting('site_name', 'Go Hiking')); ?>", your support email.</li>
                            <li><b>Create credentials → OAuth client ID</b> → Application type <b>Web application</b>.</li>
                            <li>Under <b>Authorized redirect URIs</b> add exactly: <code class="mono" style="background:var(--bone);padding:2px 6px;border-radius:5px"><?php echo e(route('auth.google.callback')); ?></code><br><small>Add your live domain's version too when you go live, e.g. https://yourdomain.com/auth/google/callback</small></li>
                            <li>Copy the <b>Client ID</b> and <b>Client secret</b> into the boxes below, tick the box and save.</li>
                        </ol>
                    </div>
                <?php elseif($g === 'Payments'): ?>
                    <p class="muted" style="margin-top:0">Turn on Flutterwave and/or Pesapal for automatic Mobile Money and card payments. Set the Flutterwave webhook URL to <code class="mono"><?php echo e(route('payment.ipn', 'flutterwave')); ?></code>. Pesapal's IPN is registered automatically. Direct Mobile Money orders are confirmed by you on the order page.</p>
                <?php endif; ?>
                <div class="form">
                    <?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($type = $f['type'] ?? 'text'); ?>
                        <div class="f <?php echo e(in_array($type, ['textarea']) ? '' : 'c6'); ?>">
                            <?php if($type === 'checkbox'): ?>
                                <label class="check"><input type="checkbox" name="<?php echo e($key); ?>" value="1" <?php if(setting($key, $f['default'] ?? '0') === '1'): echo 'checked'; endif; ?>> <?php echo e($f['label']); ?></label>
                            <?php else: ?>
                                <label for="s_<?php echo e($key); ?>"><?php echo e($f['label']); ?></label>
                                <?php if($type === 'textarea'): ?>
                                    <textarea id="s_<?php echo e($key); ?>" name="<?php echo e($key); ?>" class="textarea" rows="3"><?php echo e(setting($key, $f['default'] ?? '')); ?></textarea>
                                <?php elseif($type === 'secret'): ?>
                                    <input id="s_<?php echo e($key); ?>" type="password" name="<?php echo e($key); ?>" class="input" autocomplete="new-password" placeholder="<?php echo e(setting($key) ? '•••••••• saved, type to replace' : 'Not set'); ?>">
                                    <?php if(setting($key)): ?><span class="secret-state">✓ Saved (encrypted)</span><label class="check" style="height:auto;font-weight:500;font-size:13px"><input type="checkbox" name="<?php echo e($key); ?>_clear" value="1"> Clear</label><?php endif; ?>
                                <?php elseif($type === 'image'): ?>
                                    <div class="img-field">
                                        <?php if(setting($key)): ?><img src="<?php echo e(media(setting($key))); ?>" alt="" style="width:auto;max-width:160px;height:56px;object-fit:contain;padding:8px;border-radius:10px;background:<?php echo e($key === 'logo_light_bg' ? '#faf8f2' : 'var(--ink)'); ?>;border:1px solid var(--line)"><?php endif; ?>
                                        <div style="display:grid;gap:6px;flex:1">
                                            <input type="file" name="<?php echo e($key); ?>" accept="image/*,.svg,.ico" class="input" style="padding-top:8px">
                                            <?php if(setting($key)): ?><label class="check" style="height:auto;font-weight:500;font-size:13px"><input type="checkbox" name="<?php echo e($key); ?>_remove" value="1"> Remove</label><?php endif; ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <input id="s_<?php echo e($key); ?>" name="<?php echo e($key); ?>" class="input" value="<?php echo e(setting($key, $f['default'] ?? '')); ?>">
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="sticky-actions"><button class="btn btn--ember">Save settings</button></div>
    </form>
    <p class="muted" style="font-size:13px">Tip: wrap words in [square brackets] in the hero and promise titles to set them in the italic serif accent.</p>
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
<?php /**PATH C:\go-hiking\resources\views/admin/settings.blade.php ENDPATH**/ ?>