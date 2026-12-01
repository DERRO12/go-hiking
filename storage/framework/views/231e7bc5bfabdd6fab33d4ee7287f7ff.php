<?php if (isset($component)) { $__componentOriginalfefb4fd9b7004fa65f70c415ac76903e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.site','data' => ['title' => $trip->title,'description' => $trip->summary,'ogImage' => $trip->image_url,'overHero' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trip->title),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trip->summary),'og-image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trip->image_url),'over-hero' => true]); ?>
    <?php
        $left = $trip->seatsLeft();
    ?>
    <section class="trip-hero">
        <?php if (isset($component)) { $__componentOriginal01fba5c3fd54b636a2e82ee391a61484 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal01fba5c3fd54b636a2e82ee391a61484 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.media','data' => ['src' => $trip->image_url,'seed' => $trip->slug,'alt' => $trip->title,'dark' => true,'dataParallax' => '10']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trip->image_url),'seed' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trip->slug),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trip->title),'dark' => true,'data-parallax' => '10']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal01fba5c3fd54b636a2e82ee391a61484)): ?>
<?php $attributes = $__attributesOriginal01fba5c3fd54b636a2e82ee391a61484; ?>
<?php unset($__attributesOriginal01fba5c3fd54b636a2e82ee391a61484); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal01fba5c3fd54b636a2e82ee391a61484)): ?>
<?php $component = $__componentOriginal01fba5c3fd54b636a2e82ee391a61484; ?>
<?php unset($__componentOriginal01fba5c3fd54b636a2e82ee391a61484); ?>
<?php endif; ?>
        <div class="wrap">
            <div class="crumbs"><a href="<?php echo e(route('trips')); ?>">Trips</a> / <span><?php echo e($trip->destination?->name ?? 'Uganda'); ?></span></div>
            <h1 data-split><?php echo e($trip->title); ?></h1>
            <?php if($trip->summary): ?><p style="max-width:56ch;font-size:18px;color:rgba(243,240,231,.85)"><?php echo e($trip->summary); ?></p><?php endif; ?>
            <div class="trip-facts">
                <div><small>Date</small><b><?php echo e($trip->start_date?->format('j M') ?? 'Flexible'); ?><?php if($trip->end_date && ! $trip->end_date->eq($trip->start_date)): ?>–<?php echo e($trip->end_date->format('j M')); ?><?php endif; ?></b></div>
                <div><small>Duration</small><b><?php echo e($trip->duration_days); ?> <?php echo e(Str::plural('day', $trip->duration_days)); ?></b></div>
                <div><small>Level</small><b><?php echo e(ucfirst($trip->difficulty)); ?></b></div>
                <?php if($trip->distance): ?><div><small>Distance</small><b><?php echo e($trip->distance); ?></b></div><?php endif; ?>
                <?php if($trip->elevation): ?><div><small>Elevation</small><b><?php echo e($trip->elevation); ?></b></div><?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap trip-layout">
            <div>
                <?php if($trip->description): ?>
                    <div class="prose" data-reveal><?php echo $trip->description; ?></div>
                <?php endif; ?>

                <div class="trailmap" data-trailmap data-seed="<?php echo e($trip->slug); ?>" data-photo-src="<?php echo e($trip->image_url ?: setting('default_photo')); ?>" style="margin:48px 0;--photo:url('<?php echo e($trip->gallery_urls[0] ?? $trip->image_url ?? setting('default_photo')); ?>')" data-reveal>
                    <span class="trailmap__label" data-trailmap-label><?php echo e($trip->destination?->name ?? 'Summit'); ?> <?php echo e($trip->elevation ? '· '.$trip->elevation : ''); ?></span>
                    <div class="trailmap__hud">
                        <span><?php echo e(setting('effects_3d') === '1' ? 'Route preview · drag to rotate' : $trip->title); ?></span>
                        <span><?php if($trip->meeting_point): ?>Start <b><?php echo e($trip->meeting_point); ?></b><?php endif; ?></span>
                    </div>
                </div>

                <?php if($trip->video_embeds): ?>
                    <h2 class="block-title">Watch the trail</h2>
                    <div class="videos" style="margin-bottom:56px" data-reveal>
                        <?php $__currentLoopData = $trip->video_embeds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($v['type'] === 'iframe'): ?>
                                <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['video', 'video--portrait' => ! empty($v['portrait'])]); ?>"><iframe src="<?php echo e($v['src']); ?>" title="<?php echo e($trip->title); ?> video" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen></iframe></div>
                            <?php elseif($v['type'] === 'video'): ?>
                                <div class="video"><video src="<?php echo e($v['src']); ?>" controls playsinline preload="metadata"></video></div>
                            <?php else: ?>
                                <a href="<?php echo e($v['src']); ?>" target="_blank" rel="noopener" class="video video--link"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'youtube']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'youtube']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Watch on <?php echo e(Str::of(parse_url($v['src'], PHP_URL_HOST))->replace('www.', '')); ?></a>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>

                <?php if($trip->activePackages()->count()): ?>
                    <h2 class="block-title" id="packages">Choose your package</h2>
                    <div class="packages" data-reveal data-reveal-stagger>
                        <?php $__currentLoopData = $trip->activePackages(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['package', 'package--popular' => $pk->is_popular]); ?>">
                                <?php if($pk->is_popular): ?><span class="tag tag--ember package__badge">Most popular</span><?php endif; ?>
                                <div><h3><?php echo e($pk->name); ?></h3><?php if($pk->tagline): ?><p class="muted" style="margin:4px 0 0;font-size:14.5px"><?php echo e($pk->tagline); ?></p><?php endif; ?></div>
                                <div class="package__price"><?php echo e(ugx($pk->price)); ?> <small>/ person</small></div>
                                <?php if($pk->price_fr || $pk->price_fnr): ?><div class="package__tiers">Foreign resident <?php echo e(ugx($pk->priceFor('fr'))); ?> · Non-resident <?php echo e(ugx($pk->priceFor('fnr'))); ?></div><?php endif; ?>
                                <?php if($pk->accommodation): ?><div style="font-size:14px"><b>Stay:</b> <?php echo e($pk->accommodation); ?></div><?php endif; ?>
                                <?php if($inc = $pk->inclusionList()): ?><ul class="ticks"><?php $__currentLoopData = $inc; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($i); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul><?php endif; ?>
                                <a href="#book" class="btn <?php echo e($pk->is_popular ? 'btn--ember' : 'btn--ghost'); ?> btn--sm" data-pick-package="<?php echo e($pk->id); ?>"><span>Choose <?php echo e($pk->name); ?></span></a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>

                <?php if($trip->itinerary): ?>
                    <h2 class="block-title">Day by day</h2>
                    <div class="itinerary" data-reveal data-reveal-stagger>
                        <?php $__currentLoopData = $trip->itinerary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="day"><span class="day__n">Day <?php echo e($d['day'] ?? $loop->iteration); ?></span><div><h4><?php echo e($d['title']); ?></h4><p><?php echo nl2br(e($d['details'])); ?></p></div></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>

                <div class="grid grid--2" style="margin-top:56px;gap:40px">
                    <?php if($inc = $trip->listItems('includes')): ?>
                        <div><h3 class="block-title" style="font-size:26px">What's included</h3><ul class="ticks"><?php $__currentLoopData = $inc; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($i); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
                    <?php endif; ?>
                    <?php if($exc = $trip->listItems('excludes')): ?>
                        <div><h3 class="block-title" style="font-size:26px">Not included</h3><ul class="ticks ticks--x"><?php $__currentLoopData = $exc; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($i); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
                    <?php endif; ?>
                </div>

                <?php if($bring = $trip->listItems('gear_list')): ?>
                    <div class="panel" style="margin-top:48px;background:var(--bone);border:0">
                        <div style="display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap">
                            <div><span class="eyebrow">Pack list</span><h3 style="font-size:28px;margin-top:10px">What to bring</h3></div>
                            <a href="<?php echo e(route('rentals')); ?>" class="btn btn--sm"><span>Hire what you're missing</span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                        <ul class="ticks" style="columns:2;display:block;margin-top:18px"><?php $__currentLoopData = $bring; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li style="margin-bottom:10px;break-inside:avoid"><?php echo e($i); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
                    </div>
                <?php endif; ?>

                <div class="info-cards">
                    <div class="info-card">
                        <h4><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'clock']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clock']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Logistics</h4>
                        <ul class="ticks">
                            <?php if($trip->meeting_point): ?><li>Meet at <?php echo e($trip->meeting_point); ?></li><?php endif; ?>
                            <?php if($trip->departure_time): ?><li>Departure <?php echo e($trip->departure_time); ?></li><?php endif; ?>
                            <?php if($trip->return_time): ?><li>Back <?php echo e($trip->return_time); ?></li><?php endif; ?>
                            <?php if($trip->min_age): ?><li>Age <?php echo e($trip->min_age); ?></li><?php endif; ?>
                            <?php if($trip->booking_deadline): ?><li>Bookings close <?php echo e($trip->booking_deadline->format('D j M, H:i')); ?></li><?php endif; ?>
                        </ul>
                    </div>
                    <?php if($req = $trip->listItems('requirements')): ?>
                        <div class="info-card"><h4><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'shield']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'shield']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Requirements</h4><ul class="ticks"><?php $__currentLoopData = $req; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($r); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
                    <?php endif; ?>
                    <?php if($trip->cancellation_policy): ?>
                        <div class="info-card"><h4><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'calendar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'calendar']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Cancellation</h4><p style="margin:0"><?php echo nl2br(e($trip->cancellation_policy)); ?></p></div>
                    <?php endif; ?>
                </div>

                <div class="private-note">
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
                    <div><b>Unlocked after payment:</b> the trip WhatsApp group<?php echo e($trip->guide_name ? ', your trip leader\'s contact' : ''); ?><?php echo e($trip->meeting_map_link ? ', the pick-up map pin' : ''); ?><?php echo e($trip->joining_info ? ' and joining instructions' : ''); ?>. Sent by SMS and shown on your order page and dashboard.</div>
                </div>

                <?php if($trip->faqs): ?>
                    <h3 class="block-title" style="font-size:28px;margin-top:56px">Questions about this trip</h3>
                    <?php $__currentLoopData = $trip->faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <details class="faq-item" <?php if($loop->first): ?> open <?php endif; ?>><summary><?php echo e($f['question']); ?><i>+</i></summary><p><?php echo nl2br(e($f['answer'])); ?></p></details>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>

                <?php if($gear->count()): ?>
                    <h3 class="block-title" style="font-size:28px;margin-top:56px">Gear for this trip</h3>
                    <div class="grid grid--4"><?php $__currentLoopData = $gear; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $g]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($g)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                <?php endif; ?>
            </div>

            <aside class="book-card on-dark" id="book">
                <div>
                    <span class="eyebrow eyebrow--light">Book your seat</span>
                    <div style="display:flex;align-items:baseline;gap:10px;margin-top:10px">
                        <?php if($trip->activePackages()->count()): ?><span style="color:var(--sage);font-size:14px">from</span><?php endif; ?>
                        <span style="font-family:var(--display);font-size:38px;font-weight:600;letter-spacing:-.03em"><?php echo e(ugx($trip->fromPrice())); ?></span>
                        <span style="color:var(--sage)">/ person</span>
                    </div>
                    <?php if($trip->compare_price > $trip->price && ! $trip->activePackages()->count()): ?><s style="color:var(--sage)"><?php echo e(ugx($trip->compare_price)); ?></s><?php endif; ?>
                    <?php if($trip->hasTiers() && ! $trip->activePackages()->count()): ?>
                        <div class="tiers">
                            <?php $__currentLoopData = \App\Models\Trip::TIERS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><small><?php echo e($label); ?></small><b><?php echo e(ugx($trip->priceFor($k))); ?></b></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                    <?php if($trip->price_note): ?><small style="color:var(--sage);display:block;margin-top:8px"><?php echo e($trip->price_note); ?></small><?php endif; ?>
                </div>
                <?php
                    $deps = $trip->openDepartures();
                    $pkgs = $trip->activePackages();
                    $tierKeys = array_keys(\App\Models\Trip::TIERS);
                    $showTiers = $trip->hasTiers() || $pkgs->contains(fn ($p) => $p->price_fr || $p->price_fnr);
                    $prices = [];
                    foreach (collect(['default' => null])->union($deps->keyBy('id')) as $dk => $d) {
                        foreach (collect(['default' => null])->union($pkgs->keyBy('id')) as $pk => $pkg) {
                            if ($pkgs->count() && $pk === 'default') continue;
                            $prices[$dk][$pk] = collect($tierKeys)->mapWithKeys(fn ($k) => [$k => $trip->priceFor($k, $d, $pkg)]);
                        }
                    }
                    $selPkg = $pkgs->firstWhere('id', (int) request('package')) ?? $pkgs->firstWhere('is_popular', true) ?? $pkgs->first();
                    $selected = request('dep') ? $deps->firstWhere('id', (int) request('dep')) : null;
                    $selected = ($selected && $selected->isBookable()) ? $selected : $trip->nextDeparture();
                ?>
                <?php if (! ($deps->count())): ?>
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--sage);margin-bottom:8px"><span><?php echo e($left); ?> of <?php echo e($trip->capacity); ?> seats left</span><?php if($trip->club): ?><span>Led by <?php echo e($trip->club->name); ?></span><?php endif; ?></div>
                        <div class="seats-bar"><i style="width:<?php echo e($trip->capacity ? round(($trip->capacity - $left) / $trip->capacity * 100) : 0); ?>%"></i></div>
                    </div>
                <?php endif; ?>
                <?php if($trip->isBookable()): ?>
                    <form method="POST" action="<?php echo e(route('cart.add')); ?>" class="grid" style="gap:14px" data-trip-book data-prices='<?php echo json_encode($prices, 15, 512) ?>'>
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="kind" value="trip"><input type="hidden" name="id" value="<?php echo e($trip->id); ?>">
                        <?php if($pkgs->count()): ?>
                            <div class="dep-list pkg-list" role="radiogroup" aria-label="Package">
                                <span style="font-size:14px;font-weight:700">Choose a package</span>
                                <?php $__currentLoopData = $pkgs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="dep">
                                        <input type="radio" name="package" value="<?php echo e($pk->id); ?>" <?php if($selPkg?->id === $pk->id): echo 'checked'; endif; ?>>
                                        <span><b><?php echo e($pk->name); ?><?php if($pk->is_popular): ?> <i class="pop">Popular</i><?php endif; ?></b><small><?php echo e($pk->tagline ?? $pk->accommodation); ?></small></span>
                                        <em><?php echo e(ugx($pk->price)); ?></em>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <?php $__errorArgs = ['package'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="error-text"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <?php endif; ?>
                        <?php if($deps->count()): ?>
                            <div class="dep-list" role="radiogroup" aria-label="Departure date">
                                <span style="font-size:14px;font-weight:700">Choose a date</span>
                                <?php $__currentLoopData = $deps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php ($dl = $d->seatsLeft()); ?>
                                    <label class="<?php echo \Illuminate\Support\Arr::toCssClasses(['dep', 'is-off' => ! $d->isBookable()]); ?>">
                                        <input type="radio" name="departure" value="<?php echo e($d->id); ?>" data-left="<?php echo e($dl); ?>" <?php if($selected?->id === $d->id): echo 'checked'; endif; ?> <?php if(! $d->isBookable()): echo 'disabled'; endif; ?>>
                                        <span><b><?php echo e($d->label()); ?></b><small><?php echo e($d->isBookable() ? $dl.' '.Str::plural('seat', $dl).' left' : ($dl ? 'Booking closed' : 'Full')); ?><?php if($d->note): ?> · <?php echo e($d->note); ?><?php endif; ?></small></span>
                                        <em><?php echo e($pkgs->count() ? ($d->price !== null && $d->price != $trip->price ? (($d->price > $trip->price ? '+' : '−').number_format(abs($d->price - $trip->price))) : '') : ugx($trip->priceFor('eac', $d))); ?></em>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                        <?php if($showTiers): ?>
                            <div class="field"><label style="color:var(--bone)">I am a</label><select name="tier" class="select"><?php $__currentLoopData = \App\Models\Trip::TIERS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>"><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                        <?php endif; ?>
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
                            <span style="font-size:14px;font-weight:700">Hikers</span>
                            <div class="stepper" data-stepper><button type="button" data-step="-1">−</button><input type="number" name="qty" value="1" min="1" max="<?php echo e(min($left, 20)); ?>"><button type="button" data-step="1">+</button></div>
                        </div>
                        <div class="estimate"><span>Per person <b data-each-out style="font-size:15px"></b></span><span>Total <b data-estimate-out></b></span></div>
                        <button name="buy_now" value="1" class="btn btn--ember btn--block"><span>Book &amp; pay</span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                        <button class="btn btn--ghost btn--block" style="color:var(--bone)"><span>Add to bag, add gear</span></button>
                    </form>
                <?php else: ?>
                    <p style="color:var(--sage)"><?php echo e($left <= 0 ? 'This trip is full.' : 'Bookings for this trip are closed.'); ?></p>
                    <a href="<?php echo e(wa_link('Hi, please add me to the waitlist for '.$trip->title)); ?>" class="btn btn--wa" target="_blank" rel="noopener"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span>Join the waitlist</span></a>
                <?php endif; ?>
                <div class="grid" style="gap:10px;border-top:1px solid var(--line-l);padding-top:16px">
                    <div class="perk-line"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span>The trip WhatsApp group link is sent by SMS as soon as you pay.</span></div>
                    <div class="perk-line"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span>Hiking with a club? Use your club code at checkout.</span></div>
                    <div class="perk-line"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'tent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'tent']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span>Add hire tents or bags to the same booking.</span></div>
                </div>
                <a href="<?php echo e(wa_link('Hi, I have a question about '.$trip->title.' '.route('trip', $trip))); ?>" target="_blank" rel="noopener" style="font-size:14px;color:var(--sage);text-decoration:underline">Questions? Ask on WhatsApp</a>
            </aside>
        </div>
    </section>

    <?php if($more->count()): ?>
        <section class="section section--bone">
            <div class="wrap">
                <div class="section-head"><div><span class="eyebrow">Also coming up</span><h2 style="font-size:clamp(30px,3.6vw,48px)">More trips</h2></div></div>
                <div class="grid grid--3"><?php $__currentLoopData = $more; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginalf40af3336376e041603598099dbd5fdc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf40af3336376e041603598099dbd5fdc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.trip-card','data' => ['trip' => $t]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('trip-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['trip' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($t)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf40af3336376e041603598099dbd5fdc)): ?>
<?php $attributes = $__attributesOriginalf40af3336376e041603598099dbd5fdc; ?>
<?php unset($__attributesOriginalf40af3336376e041603598099dbd5fdc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf40af3336376e041603598099dbd5fdc)): ?>
<?php $component = $__componentOriginalf40af3336376e041603598099dbd5fdc; ?>
<?php unset($__componentOriginalf40af3336376e041603598099dbd5fdc); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
            </div>
        </section>
    <?php endif; ?>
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
<?php /**PATH C:\go-hiking\resources\views/site/trip.blade.php ENDPATH**/ ?>