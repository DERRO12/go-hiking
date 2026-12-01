<?php if (isset($component)) { $__componentOriginalfefb4fd9b7004fa65f70c415ac76903e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.site','data' => ['title' => 'Expedition calendar','overHero' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Expedition calendar','over-hero' => true]); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['section' => 'page_calendar','crumb' => 'Calendar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['section' => 'page_calendar','crumb' => 'Calendar']); ?>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:26px">
            <a href="<?php echo e(route('calendar.ics', request()->only('type', 'difficulty', 'destination'))); ?>" class="btn btn--light btn--sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span>Add all trips to my calendar</span></a>
            <a href="<?php echo e(route('inquire', ['type' => 'private_trip'])); ?>" class="btn btn--ghost btn--sm" style="color:var(--bone)"><span>Request a private expedition</span></a>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala9d931d4f11b4d2850df99e991db1dca)): ?>
<?php $attributes = $__attributesOriginala9d931d4f11b4d2850df99e991db1dca; ?>
<?php unset($__attributesOriginala9d931d4f11b4d2850df99e991db1dca); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala9d931d4f11b4d2850df99e991db1dca)): ?>
<?php $component = $__componentOriginala9d931d4f11b4d2850df99e991db1dca; ?>
<?php unset($__componentOriginala9d931d4f11b4d2850df99e991db1dca); ?>
<?php endif; ?>

    <section class="section--tight" style="padding-bottom:100px">
        <div class="wrap">
            <form class="toolbar" method="GET">
                <div class="chips">
                    <a class="chip <?php if(! request('type')): ?> is-active <?php endif; ?>" href="<?php echo e(route('calendar', request()->except('type'))); ?>">All</a>
                    <?php $__currentLoopData = \App\Models\Trip::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a class="chip <?php if(request('type') === $k): ?> is-active <?php endif; ?>" href="<?php echo e(route('calendar', array_merge(request()->query(), ['type' => $k]))); ?>"><?php echo e($v); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <?php if(request('type')): ?><input type="hidden" name="type" value="<?php echo e(request('type')); ?>"><?php endif; ?>
                    <select name="destination" class="select" style="width:auto;height:42px" onchange="this.form.submit()">
                        <option value="">All mountains &amp; places</option>
                        <?php $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d->slug); ?>" <?php if(request('destination') === $d->slug): echo 'selected'; endif; ?>><?php echo e($d->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <select name="difficulty" class="select" style="width:auto;height:42px" onchange="this.form.submit()">
                        <option value="">Any level</option>
                        <?php $__currentLoopData = \App\Models\Trip::DIFFICULTIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(request('difficulty') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </form>

            <?php if($rules = content('page_calendar.rules')): ?>
                <div class="cal-rules"><?php $__currentLoopData = $rules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><?php echo e($r); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
            <?php endif; ?>

            <?php $__empty_1 = true; $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month => $entries): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="cal-month" data-reveal>
                    <h2 class="cal-month__title"><?php echo e($month); ?> <small><?php echo e($entries->count()); ?> <?php echo e(Str::plural('departure', $entries->count())); ?></small></h2>
                    <?php $__currentLoopData = $entries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($t = $e['trip']); ?>
                        <a href="<?php echo e($e['url']); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['cal-row', 'is-off' => ! $e['bookable']]); ?>">
                            <div class="cal-date"><b><?php echo e($e['date']->format('d')); ?></b><span><?php echo e($e['date']->format('D')); ?></span></div>
                            <div class="cal-main">
                                <h3><?php echo e($t->title); ?></h3>
                                <div class="cal-meta">
                                    <span><?php echo e($t->type_label); ?></span>
                                    <span class="diff"><?php for($i = 1; $i <= 4; $i++): ?><i class="<?php echo e($i <= $t->difficulty_level ? 'on' : ''); ?>"></i><?php endfor; ?></span><span><?php echo e(ucfirst($t->difficulty)); ?></span>
                                    <span><?php echo e($t->duration_days); ?> <?php echo e(Str::plural('day', $t->duration_days)); ?></span>
                                    <?php if($t->altitude): ?><span><?php echo e($t->altitude); ?></span><?php endif; ?>
                                    <?php if($t->distance): ?><span><?php echo e($t->distance); ?></span><?php endif; ?>
                                    <?php if($t->destination): ?><span><?php echo e($t->destination->name); ?></span><?php endif; ?>
                                </div>
                            </div>
                            <div class="cal-seats">
                                <?php if(! $e['bookable']): ?><span class="tag tag--ghost"><?php echo e($e['left'] ? 'Closed' : 'Full'); ?></span>
                                <?php else: ?><span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['tag', 'tag--ember' => $e['left'] <= 5]); ?>"><?php echo e($e['left']); ?> <?php echo e(Str::plural('slot', $e['left'])); ?> left</span><?php endif; ?>
                            </div>
                            <div class="cal-price">
                                <?php if($t->activePackages()->count()): ?><small style="display:block"><?php echo e($t->activePackages()->count()); ?> packages · from</small><?php endif; ?>
                                <?php if($t->hasTiers()): ?>
                                    <small>EAC</small><?php echo e(ugx($e['price'])); ?>

                                    <small style="display:block">FR <?php echo e(number_format($t->priceFor('fr', $e['departure']))); ?> · FNR <?php echo e(number_format($t->priceFor('fnr', $e['departure']))); ?></small>
                                <?php else: ?>
                                    <?php echo e(ugx($e['price'])); ?>

                                <?php endif; ?>
                                <?php if($t->price_note): ?><small style="display:block"><?php echo e($t->price_note); ?></small><?php endif; ?>
                            </div>
                            <span class="btn btn--sm <?php echo e($e['bookable'] ? 'btn--ember' : 'btn--ghost'); ?>"><?php echo e($e['bookable'] ? 'Book now' : 'Details'); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty"><h3>No departures match</h3><p>Try another filter, or request a private trip on your own dates.</p><a href="<?php echo e(route('inquire', ['type' => 'private_trip'])); ?>" class="btn"><span>Request a private expedition</span></a></div>
            <?php endif; ?>
        </div>
    </section>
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
<?php /**PATH C:\go-hiking\resources\views/site/calendar.blade.php ENDPATH**/ ?>