<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Page content']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Page content']); ?>
    <?php
        $previewUrls = ['home' => route('home'), 'page_shop' => route('shop'), 'page_hire' => route('rentals'), 'page_trips' => route('trips'), 'page_campsites' => route('campsites'), 'page_destinations' => route('destinations'), 'page_journal' => route('blog'), 'page_clubs' => route('partners'), 'page_about' => route('about'), 'page_contact' => route('contact'), 'page_faq' => route('faq'), 'page_gallery' => route('gallery'), 'footer' => route('home')];
        $preview = $previewUrls[$current] ?? (str_starts_with($current, 'home_') ? route('home') : route('home'));
    ?>
    <div class="page-title">
        <div><h1>Page content</h1><p>Edit every heading, paragraph, button and hero on the site. Wrap words in [brackets] to show them in the italic accent.</p></div>
        <a href="<?php echo e($preview); ?>" target="_blank" class="btn btn--ghost"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'eye']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'eye']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Preview page</a>
    </div>

    <div class="content-layout">
        <nav class="content-nav card">
            <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <h6><?php echo e($page); ?></h6>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('admin.content', ['s' => $key])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['on' => $key === $current]); ?>"><?php echo e($s['label']); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <div>
            <form method="POST" action="<?php echo e(route('admin.content.save')); ?>" enctype="multipart/form-data" class="card">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="s" value="<?php echo e($current); ?>">
                <h3 style="font-size:22px"><?php echo e($section['page']); ?> · <?php echo e($section['label']); ?></h3>
                <div class="form">
                    <?php $__currentLoopData = $section['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $def): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            [$type, $label] = $def;
                            $val = content($current.'.'.$field);
                            $wide = in_array($type, ['textarea', 'items', 'list', 'image', 'video']);
                        ?>
                        <div class="f <?php echo e($wide ? '' : 'c6'); ?>">
                            <?php if($type === 'checkbox'): ?>
                                <label class="check"><input type="checkbox" name="<?php echo e($field); ?>" value="1" <?php if($val): echo 'checked'; endif; ?>> <?php echo e($label); ?></label>
                            <?php else: ?>
                                <label for="c_<?php echo e($field); ?>"><?php echo e($label); ?></label>
                                <?php switch($type):
                                    case ('textarea'): ?>
                                        <textarea id="c_<?php echo e($field); ?>" name="<?php echo e($field); ?>" class="textarea" rows="3"><?php echo e($val); ?></textarea>
                                        <?php break; ?>
                                    <?php case ('list'): ?>
                                        <textarea id="c_<?php echo e($field); ?>" name="<?php echo e($field); ?>" class="textarea" rows="<?php echo e(max(3, count($val) + 1)); ?>"><?php echo e(implode("\n", $val)); ?></textarea>
                                        <small>One per line.</small>
                                        <?php break; ?>
                                    <?php case ('select'): ?>
                                        <select id="c_<?php echo e($field); ?>" name="<?php echo e($field); ?>" class="select"><?php $__currentLoopData = $def[3]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($val === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                                        <?php break; ?>
                                    <?php case ('image'): ?>
                                    <?php case ('video'): ?>
                                        <div class="img-field">
                                            <?php if($val): ?>
                                                <?php if($type === 'image'): ?><img src="<?php echo e(media($val)); ?>" alt=""><?php else: ?><video src="<?php echo e(media($val)); ?>" muted style="width:160px;border-radius:10px"></video><?php endif; ?>
                                            <?php endif; ?>
                                            <div style="display:grid;gap:8px;flex:1">
                                                <input type="file" name="<?php echo e($field); ?>" accept="<?php echo e($type === 'image' ? 'image/*' : 'video/mp4,video/webm'); ?>" class="input" style="padding-top:8px">
                                                <input type="text" name="<?php echo e($field); ?>_url" class="input" placeholder="…or paste a <?php echo e($type); ?> URL">
                                                <?php if($val): ?><label class="check" style="height:auto;font-weight:500;font-size:13px"><input type="checkbox" name="<?php echo e($field); ?>_remove" value="1"> Remove</label><?php endif; ?>
                                            </div>
                                        </div>
                                        <?php break; ?>
                                    <?php case ('items'): ?>
                                        <div data-repeater>
                                            <div data-rows>
                                                <?php $__currentLoopData = $val; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="rep-row" style="grid-template-columns:repeat(<?php echo e(count($def['sub'])); ?>, 1fr) 36px">
                                                        <?php $__currentLoopData = $def['sub']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sk => $sl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><input class="input" data-name="<?php echo e($field); ?>[__i__][<?php echo e($sk); ?>]" value="<?php echo e($row[$sk] ?? ''); ?>" placeholder="<?php echo e($sl); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        <button class="btn btn--danger btn--sm" data-del style="height:42px">×</button>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                            <template><div class="rep-row" style="grid-template-columns:repeat(<?php echo e(count($def['sub'])); ?>, 1fr) 36px"><?php $__currentLoopData = $def['sub']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sk => $sl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><input class="input" data-name="<?php echo e($field); ?>[__i__][<?php echo e($sk); ?>]" placeholder="<?php echo e($sl); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div></template>
                                            <button class="btn btn--ghost btn--sm" data-add><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>Add</button>
                                        </div>
                                        <?php break; ?>
                                    <?php default: ?>
                                        <input id="c_<?php echo e($field); ?>" name="<?php echo e($field); ?>" value="<?php echo e($val); ?>" class="input">
                                <?php endswitch; ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <div class="sticky-actions"><button class="btn btn--ember">Save <?php echo e(strtolower($section['label'])); ?></button></div>
                </div>
            </form>
            <form method="POST" action="<?php echo e(route('admin.content.reset')); ?>" data-confirm="Restore the original text for this section? Your edits here will be lost." style="margin-top:12px">
                <?php echo csrf_field(); ?> <input type="hidden" name="s" value="<?php echo e($current); ?>">
                <button class="btn btn--ghost btn--sm">Restore original text</button>
            </form>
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
<?php /**PATH C:\go-hiking\resources\views/admin/content.blade.php ENDPATH**/ ?>