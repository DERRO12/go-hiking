<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => ($item->exists ? 'Edit ' : 'New ').$r['singular']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(($item->exists ? 'Edit ' : 'New ').$r['singular'])]); ?>
    <div class="page-title">
        <div>
            <a href="<?php echo e(route('admin.resource.index', $r['key'])); ?>" class="muted mono">← <?php echo e($r['label']); ?></a>
            <h1 style="margin-top:6px"><?php echo e($item->exists ? ($item->name ?? $item->title ?? $item->code ?? $item->question ?? 'Edit '.$r['singular']) : 'New '.$r['singular']); ?></h1>
        </div>
        <?php if($item->exists): ?>
            <?php
                $routes = ['products' => 'product', 'trips' => 'trip', 'campsites' => 'campsite', 'posts' => 'blog.show', 'destinations' => 'destinations.show', 'pages' => 'page'];
                $publicRoute = $routes[$r['key']] ?? null;
            ?>
            <?php if($publicRoute && $item->slug): ?><a href="<?php echo e(route($publicRoute, $item->slug)); ?>" target="_blank" class="btn btn--ghost"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>View on site</a><?php endif; ?>
        <?php endif; ?>
    </div>

    <form method="POST" enctype="multipart/form-data" action="<?php echo e($item->exists ? route('admin.resource.update', [$r['key'], $item->id]) : route('admin.resource.store', $r['key'])); ?>" class="card">
        <?php echo csrf_field(); ?>
        <?php if($item->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
        <div class="form">
            <?php $__currentLoopData = $r['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $type = $f['type'];
                    $label = $f['label'] ?? ucfirst(str_replace('_', ' ', $name));
                    $val = old($name, $item->exists ? $item->{$name} : ($f['default'] ?? null));
                    $col = 'c'.($f['col'] ?? 12);
                ?>
                <?php if($type === 'section'): ?>
                    <div class="f-section"><?php echo e($f['label']); ?></div>
                    <?php continue; ?>
                <?php endif; ?>
                <div class="f <?php echo e($col); ?>">
                    <?php if($type !== 'checkbox'): ?><label for="f_<?php echo e($name); ?>"><?php echo e($label); ?></label><?php endif; ?>
                    <?php switch($type):
                        case ('textarea'): ?>
                            <textarea id="f_<?php echo e($name); ?>" name="<?php echo e($name); ?>" class="textarea" rows="<?php echo e($f['rows'] ?? 4); ?>"><?php echo e($val); ?></textarea>
                            <?php break; ?>
                        <?php case ('html'): ?>
                            <div data-rte>
                                <div class="rte-bar">
                                    <button data-cmd="bold"><b>B</b></button><button data-cmd="italic"><i>I</i></button>
                                    <button data-cmd="formatBlock:H2">H2</button><button data-cmd="formatBlock:H3">H3</button><button data-cmd="formatBlock:P">¶</button>
                                    <button data-cmd="insertUnorderedList">• List</button><button data-cmd="insertOrderedList">1. List</button>
                                    <button data-cmd="formatBlock:BLOCKQUOTE">“ Quote</button><button data-cmd="createLink">Link</button><button data-cmd="insertImage">Image</button>
                                    <button data-cmd="removeFormat">Clear</button><button data-cmd="source" style="margin-left:auto">&lt;/&gt; HTML</button>
                                </div>
                                <div class="rte" contenteditable="true"></div>
                                <textarea name="<?php echo e($name); ?>" class="textarea rte-src" hidden><?php echo e($val); ?></textarea>
                            </div>
                            <?php break; ?>
                        <?php case ('select'): ?>
                            <select id="f_<?php echo e($name); ?>" name="<?php echo e($name); ?>" class="select">
                                <?php if (! (isset($f['default']))): ?><option value="">—</option><?php endif; ?>
                                <?php $__currentLoopData = $f['options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if((string) $val === (string) $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php break; ?>
                        <?php case ('checkbox'): ?>
                            <label class="check"><input type="checkbox" name="<?php echo e($name); ?>" value="1" <?php if($val): echo 'checked'; endif; ?>> <?php echo e($label); ?></label>
                            <?php break; ?>
                        <?php case ('money'): ?>
                        <?php case ('number'): ?>
                            <input id="f_<?php echo e($name); ?>" type="number" step="<?php echo e($f['step'] ?? 1); ?>" name="<?php echo e($name); ?>" value="<?php echo e($val); ?>" class="input">
                            <?php break; ?>
                        <?php case ('date'): ?>
                            <input id="f_<?php echo e($name); ?>" type="date" name="<?php echo e($name); ?>" value="<?php echo e($val ? \Illuminate\Support\Carbon::parse($val)->format('Y-m-d') : ''); ?>" class="input">
                            <?php break; ?>
                        <?php case ('datetime'): ?>
                            <input id="f_<?php echo e($name); ?>" type="datetime-local" name="<?php echo e($name); ?>" value="<?php echo e($val ? \Illuminate\Support\Carbon::parse($val)->format('Y-m-d\TH:i') : ''); ?>" class="input">
                            <?php break; ?>
                        <?php case ('password'): ?>
                            <input id="f_<?php echo e($name); ?>" type="password" name="<?php echo e($name); ?>" class="input" autocomplete="new-password">
                            <?php break; ?>
                        <?php case ('url'): ?>
                            <input id="f_<?php echo e($name); ?>" type="url" name="<?php echo e($name); ?>" value="<?php echo e($val); ?>" class="input" placeholder="<?php echo e($f['placeholder'] ?? 'https://'); ?>">
                            <?php break; ?>
                        <?php case ('image'): ?>
                            <div class="img-field">
                                <?php if($item->{$name}): ?><img src="<?php echo e(media($item->{$name})); ?>" alt=""><?php endif; ?>
                                <div style="display:grid;gap:8px;flex:1">
                                    <input type="file" name="<?php echo e($name); ?>" accept="image/*" class="input" style="padding-top:8px">
                                    <input type="text" name="<?php echo e($name); ?>_url" class="input" placeholder="…or paste an image URL">
                                    <?php if($item->{$name}): ?><label class="check" style="height:auto"><input type="checkbox" name="<?php echo e($name); ?>_remove" value="1"> Remove image</label><?php endif; ?>
                                </div>
                            </div>
                            <?php break; ?>
                        <?php case ('gallery'): ?>
                            <?php if($item->{$name}): ?>
                                <div class="gal">
                                    <?php $__currentLoopData = $item->{$name}; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label title="Untick to remove"><img src="<?php echo e(media($g)); ?>" alt=""><input type="checkbox" name="<?php echo e($name); ?>_keep[]" value="<?php echo e($g); ?>" checked></label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="<?php echo e($name); ?>[]" multiple accept="image/*" class="input" style="padding-top:8px">
                            <textarea name="<?php echo e($name); ?>_urls" class="textarea" rows="2" placeholder="…or paste image URLs, one per line" style="min-height:50px"></textarea>
                            <?php break; ?>
                        <?php case ('specs'): ?>
                            <textarea id="f_<?php echo e($name); ?>" name="<?php echo e($name); ?>" class="textarea" rows="5" placeholder="Weight: 1.2 kg&#10;Sizes: S, M, L, XL"><?php echo e(is_array($val) ? collect($val)->map(fn ($v, $k) => "$k: $v")->implode("\n") : $val); ?></textarea>
                            <?php break; ?>
                        <?php case ('videos'): ?>
                            <?php if($item->exists && $item->video_embeds): ?>
                                <div class="gal">
                                    <?php $__currentLoopData = $item->video_embeds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="pill" title="<?php echo e($v['url']); ?>"><?php echo e($v['type'] === 'video' ? 'Uploaded clip' : parse_url($v['url'], PHP_URL_HOST)); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                            <textarea id="f_<?php echo e($name); ?>" name="<?php echo e($name); ?>" class="textarea" rows="3" placeholder="https://youtu.be/…&#10;https://www.tiktok.com/@club/video/…"><?php echo e(implode("\n", (array) $val)); ?></textarea>
                            <input type="file" name="<?php echo e($name); ?>_files[]" multiple accept="video/mp4,video/webm,video/quicktime" class="input" style="padding-top:8px">
                            <?php break; ?>
                        <?php case ('options'): ?>
                            <div data-repeater>
                                <div data-rows>
                                    <?php $__currentLoopData = (array) $val; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="rep-row" style="grid-template-columns:160px 140px 1fr 36px">
                                            <input class="input" data-name="<?php echo e($name); ?>[__i__][name]" value="<?php echo e($o['name']); ?>" placeholder="Option, e.g. Colour">
                                            <select class="select" data-name="<?php echo e($name); ?>[__i__][type]"><option value="button" <?php if(($o['type'] ?? '') !== 'color'): echo 'selected'; endif; ?>>Buttons</option><option value="color" <?php if(($o['type'] ?? '') === 'color'): echo 'selected'; endif; ?>>Colour swatches</option></select>
                                            <input class="input" data-name="<?php echo e($name); ?>[__i__][values]" value="<?php echo e(collect($o['values'])->map(fn ($v) => trim($v['label'].' '.($v['hex'] ?? '')))->implode(', ')); ?>" placeholder="Values, comma separated">
                                            <button class="btn btn--danger btn--sm" data-del style="height:42px">×</button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <template><div class="rep-row" style="grid-template-columns:160px 140px 1fr 36px"><input class="input" data-name="<?php echo e($name); ?>[__i__][name]" placeholder="Option, e.g. Size"><select class="select" data-name="<?php echo e($name); ?>[__i__][type]"><option value="button">Buttons</option><option value="color">Colour swatches</option></select><input class="input" data-name="<?php echo e($name); ?>[__i__][values]" placeholder="S, M, L, XL  or  Forest #2f5a3a, Sand #d8c7a3"><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div></template>
                                <div style="display:flex;gap:8px;flex-wrap:wrap">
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
<?php endif; ?>Add option</button>
                                    <span class="muted" style="font-size:12px;align-self:center">Quick ideas: Size · Colour · Capacity (2P, 3P) · Shoe size (39–45) · Volume (25L, 40L) · Temperature rating</span>
                                </div>
                            </div>
                            <?php break; ?>
                        <?php case ('variants'): ?>
                            <?php if($item->exists && $item->variants->count()): ?>
                                <div class="table-wrap" style="margin-top:4px">
                                    <table class="variants-table">
                                        <thead><tr><th>Variant</th><th>Photo</th><th>SKU</th><th>Price</th><th>Was</th><?php if($item->is_rentable): ?><th>Hire/day</th><?php endif; ?><th>Availability</th><th>Stock</th><th>On</th></tr></thead>
                                        <tbody>
                                            <?php $__currentLoopData = $item->variants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td style="white-space:nowrap">
                                                        <?php $__currentLoopData = $v->values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $on => $vv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <?php ($hex = collect(collect($item->options)->firstWhere('name', $on)['values'] ?? [])->firstWhere('label', $vv)['hex'] ?? null); ?>
                                                            <span class="pill" style="margin:1px"><?php if($hex): ?><i class="sw" style="background:<?php echo e($hex); ?>"></i><?php endif; ?><?php echo e($vv); ?></span>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </td>
                                                    <td style="min-width:150px"><?php if($v->image): ?><img src="<?php echo e($v->image_url); ?>" class="thumb" style="display:inline-block;vertical-align:middle;margin-right:6px"><?php endif; ?><input type="file" name="variant_images[<?php echo e($v->id); ?>]" accept="image/*" style="max-width:150px;font-size:12px"></td>
                                                    <td><input class="input" name="variants[<?php echo e($v->id); ?>][sku]" value="<?php echo e($v->sku); ?>" style="width:110px"></td>
                                                    <td><input class="input" type="number" name="variants[<?php echo e($v->id); ?>][price]" value="<?php echo e($v->price); ?>" placeholder="<?php echo e($item->price); ?>" style="width:110px"></td>
                                                    <td><input class="input" type="number" name="variants[<?php echo e($v->id); ?>][compare_price]" value="<?php echo e($v->compare_price); ?>" style="width:100px"></td>
                                                    <?php if($item->is_rentable): ?><td><input class="input" type="number" name="variants[<?php echo e($v->id); ?>][rent_price_per_day]" value="<?php echo e($v->rent_price_per_day); ?>" placeholder="<?php echo e($item->rent_price_per_day); ?>" style="width:95px"></td><?php endif; ?>
                                                    <td><select class="select" name="variants[<?php echo e($v->id); ?>][availability]" style="width:130px"><option value="">Same as product</option><?php $__currentLoopData = ['preorder' => 'Pre-order', 'in_stock' => 'In stock', 'out_of_stock' => 'Sold out']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($v->availability === $k): echo 'selected'; endif; ?>><?php echo e($l); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></td>
                                                    <td><input class="input" type="number" name="variants[<?php echo e($v->id); ?>][stock]" value="<?php echo e($v->stock); ?>" style="width:70px"></td>
                                                    <td><input type="checkbox" name="variants[<?php echo e($v->id); ?>][is_active]" value="1" <?php if($v->is_active): echo 'checked'; endif; ?> style="width:18px;height:18px;accent-color:var(--fern)"></td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                                <small>Leave price empty to use the product price. Untick "On" to hide a combination you don't sell.</small>
                            <?php else: ?>
                                <p class="muted" style="margin:0;font-size:13px">Variants appear here after you add options and save.</p>
                            <?php endif; ?>
                            <?php break; ?>
                        <?php case ('packages'): ?>
                            <input type="hidden" name="<?php echo e($name); ?>_present" value="1">
                            <div data-repeater>
                                <div data-rows class="pkg-rows">
                                    <?php $__currentLoopData = $item->exists ? $item->packages : []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="rep-row pkg-row">
                                            <input type="hidden" data-name="<?php echo e($name); ?>[__i__][id]" value="<?php echo e($p->id); ?>">
                                            <input class="input" data-name="<?php echo e($name); ?>[__i__][name]" value="<?php echo e($p->name); ?>" placeholder="Package name, e.g. Lodge comfort">
                                            <input class="input" data-name="<?php echo e($name); ?>[__i__][tagline]" value="<?php echo e($p->tagline); ?>" placeholder="Short line, e.g. Hot showers & proper beds">
                                            <input class="input" data-name="<?php echo e($name); ?>[__i__][accommodation]" value="<?php echo e($p->accommodation); ?>" placeholder="Accommodation">
                                            <input class="input" type="number" data-name="<?php echo e($name); ?>[__i__][price]" value="<?php echo e($p->price); ?>" placeholder="Price EAC">
                                            <input class="input" type="number" data-name="<?php echo e($name); ?>[__i__][price_fr]" value="<?php echo e($p->price_fr); ?>" placeholder="Foreign resident">
                                            <input class="input" type="number" data-name="<?php echo e($name); ?>[__i__][price_fnr]" value="<?php echo e($p->price_fnr); ?>" placeholder="Foreign non-resident">
                                            <input class="input" type="number" data-name="<?php echo e($name); ?>[__i__][seats_per_departure]" value="<?php echo e($p->seats_per_departure); ?>" placeholder="Seat limit per date">
                                            <textarea class="textarea pkg-inc" data-name="<?php echo e($name); ?>[__i__][inclusions]" rows="3" placeholder="What's included, one per line"><?php echo e($p->inclusions); ?></textarea>
                                            <label class="check"><input type="checkbox" data-name="<?php echo e($name); ?>[__i__][is_popular]" value="1" <?php if($p->is_popular): echo 'checked'; endif; ?>> Most popular</label>
                                            <label class="check"><input type="checkbox" data-name="<?php echo e($name); ?>[__i__][is_active]" value="1" <?php if($p->is_active): echo 'checked'; endif; ?>> On sale</label>
                                            <button class="btn btn--danger btn--sm" data-del>Remove</button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <template><div class="rep-row pkg-row"><input class="input" data-name="<?php echo e($name); ?>[__i__][name]" placeholder="Package name, e.g. Budget camping"><input class="input" data-name="<?php echo e($name); ?>[__i__][tagline]" placeholder="Short line"><input class="input" data-name="<?php echo e($name); ?>[__i__][accommodation]" placeholder="Accommodation"><input class="input" type="number" data-name="<?php echo e($name); ?>[__i__][price]" placeholder="Price EAC"><input class="input" type="number" data-name="<?php echo e($name); ?>[__i__][price_fr]" placeholder="Foreign resident"><input class="input" type="number" data-name="<?php echo e($name); ?>[__i__][price_fnr]" placeholder="Foreign non-resident"><input class="input" type="number" data-name="<?php echo e($name); ?>[__i__][seats_per_departure]" placeholder="Seat limit per date"><textarea class="textarea pkg-inc" data-name="<?php echo e($name); ?>[__i__][inclusions]" rows="3" placeholder="What's included, one per line"></textarea><label class="check"><input type="checkbox" data-name="<?php echo e($name); ?>[__i__][is_popular]" value="1"> Most popular</label><label class="check"><input type="checkbox" data-name="<?php echo e($name); ?>[__i__][is_active]" value="1" checked> On sale</label><button class="btn btn--danger btn--sm" data-del>Remove</button></div></template>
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
<?php endif; ?>Add package</button>
                            </div>
                            <?php break; ?>
                        <?php case ('departures'): ?>
                            <input type="hidden" name="<?php echo e($name); ?>_present" value="1">
                            <div data-repeater>
                                <div class="rep-row rep-head" style="grid-template-columns:1.2fr 1.2fr .7fr 1fr 1fr .9fr 36px"><small>Start</small><small>End</small><small>Seats</small><small>Price (EAC)</small><small>Status</small><small>Booked</small><span></span></div>
                                <div data-rows>
                                    <?php $__currentLoopData = $item->exists ? $item->departures : []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="rep-row" style="grid-template-columns:1.2fr 1.2fr .7fr 1fr 1fr .9fr 36px">
                                            <input type="hidden" data-name="<?php echo e($name); ?>[__i__][id]" value="<?php echo e($d->id); ?>">
                                            <input type="date" class="input" data-name="<?php echo e($name); ?>[__i__][start_date]" value="<?php echo e($d->start_date->format('Y-m-d')); ?>">
                                            <input type="date" class="input" data-name="<?php echo e($name); ?>[__i__][end_date]" value="<?php echo e($d->end_date?->format('Y-m-d')); ?>">
                                            <input type="number" class="input" data-name="<?php echo e($name); ?>[__i__][capacity]" value="<?php echo e($d->capacity); ?>" placeholder="<?php echo e($item->capacity); ?>">
                                            <input type="number" class="input" data-name="<?php echo e($name); ?>[__i__][price]" value="<?php echo e($d->price); ?>" placeholder="<?php echo e($item->price); ?>">
                                            <select class="select" data-name="<?php echo e($name); ?>[__i__][status]"><?php $__currentLoopData = ['open' => 'Open', 'closed' => 'Closed', 'cancelled' => 'Cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($d->status === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                                            <span class="mono" style="padding-top:12px"><?php echo e($d->bookedSeats()); ?>/<?php echo e($d->capacityValue()); ?></span>
                                            <button class="btn btn--danger btn--sm" data-del style="height:42px">×</button>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <template><div class="rep-row" style="grid-template-columns:1.2fr 1.2fr .7fr 1fr 1fr .9fr 36px"><input type="date" class="input" data-name="<?php echo e($name); ?>[__i__][start_date]"><input type="date" class="input" data-name="<?php echo e($name); ?>[__i__][end_date]"><input type="number" class="input" data-name="<?php echo e($name); ?>[__i__][capacity]" placeholder="default"><input type="number" class="input" data-name="<?php echo e($name); ?>[__i__][price]" placeholder="default"><select class="select" data-name="<?php echo e($name); ?>[__i__][status]"><option value="open">Open</option><option value="closed">Closed</option><option value="cancelled">Cancelled</option></select><span class="mono" style="padding-top:12px">new</span><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div></template>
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
<?php endif; ?>Add departure date</button>
                            </div>
                            <?php break; ?>
                        <?php case ('faqs'): ?>
                            <div data-itinerary>
                                <div data-rows>
                                    <?php $__currentLoopData = (array) $val; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="itin-row"><span>Q</span><input class="input" data-name="<?php echo e($name); ?>[__i__][question]" value="<?php echo e($q['question'] ?? ''); ?>" placeholder="Question"><textarea class="textarea" data-name="<?php echo e($name); ?>[__i__][answer]" rows="2" style="min-height:42px" placeholder="Answer"><?php echo e($q['answer'] ?? ''); ?></textarea><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <template><div class="itin-row"><span>Q</span><input class="input" data-name="<?php echo e($name); ?>[__i__][question]" placeholder="Question"><textarea class="textarea" data-name="<?php echo e($name); ?>[__i__][answer]" rows="2" style="min-height:42px" placeholder="Answer"></textarea><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div></template>
                                <button class="btn btn--ghost btn--sm" data-add data-label="Q"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>Add question</button>
                            </div>
                            <?php break; ?>
                        <?php case ('itinerary'): ?>
                            <div data-itinerary>
                                <div data-rows>
                                    <?php $__currentLoopData = (array) $val; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="itin-row"><span>Day <?php echo e($i + 1); ?></span><input class="input" data-name="<?php echo e($name); ?>[__i__][title]" value="<?php echo e($d['title'] ?? ''); ?>" placeholder="Title"><textarea class="textarea" data-name="<?php echo e($name); ?>[__i__][details]" rows="2" style="min-height:42px" placeholder="What happens"><?php echo e($d['details'] ?? ''); ?></textarea><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <template><div class="itin-row"><span>Day</span><input class="input" data-name="<?php echo e($name); ?>[__i__][title]" placeholder="Title"><textarea class="textarea" data-name="<?php echo e($name); ?>[__i__][details]" rows="2" style="min-height:42px" placeholder="What happens"></textarea><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div></template>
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
<?php endif; ?>Add day</button>
                            </div>
                            <?php break; ?>
                        <?php default: ?>
                            <input id="f_<?php echo e($name); ?>" type="text" name="<?php echo e($name); ?>" value="<?php echo e($val); ?>" class="input">
                    <?php endswitch; ?>
                    <?php if(! empty($f['help'])): ?><small><?php echo e($f['help']); ?></small><?php endif; ?>
                    <?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="err"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if (! ($r['readonly'] ?? false)): ?>
                <div class="sticky-actions"><button class="btn btn--ember"><?php echo e($item->exists ? 'Save changes' : 'Create '.$r['singular']); ?></button><a href="<?php echo e(route('admin.resource.index', $r['key'])); ?>" class="btn btn--ghost">Cancel</a></div>
            <?php endif; ?>
        </div>
    </form>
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
<?php /**PATH C:\go-hiking\resources\views/admin/resource/form.blade.php ENDPATH**/ ?>