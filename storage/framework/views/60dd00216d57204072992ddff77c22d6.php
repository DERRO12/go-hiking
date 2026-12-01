<?php
    $featuredTrip = $trips->first();
    $bgMode = content('home_hero.bg_mode');
    $bgImage = content('home_hero.bg_image');
    $bgVideo = content('home_hero.bg_video');
    $useSlider = $bgMode === 'slider' && $slides->count() > 0;
    $counts = ['{gear}' => $stats['products'], '{trips}' => $stats['trips'], '{clubs}' => $stats['clubs']];
?>
<?php if (isset($component)) { $__componentOriginalfefb4fd9b7004fa65f70c415ac76903e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.site','data' => ['overHero' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['over-hero' => true]); ?>

    
    <section class="<?php echo \Illuminate\Support\Arr::toCssClasses(['hero', 'hero--overlay-'.content('home_hero.overlay'), 'hero--slider' => $useSlider]); ?>" data-hero-scene-wrap <?php if($useSlider): ?> data-hero-slider aria-roledescription="carousel" <?php endif; ?>>
        <?php if($useSlider): ?>
            <?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['hs-slide', 'is-active' => $loop->first]); ?>" data-seconds="<?php echo e(max(3, $s->seconds)); ?>" aria-roledescription="slide" aria-label="<?php echo e($loop->iteration); ?> of <?php echo e($slides->count()); ?>" <?php if (! ($loop->first)): ?> aria-hidden="true" <?php endif; ?>>
                    <div class="hs-media">
                        <?php if($s->video): ?>
                            <video src="<?php echo e($s->video_url); ?>" <?php if($s->image): ?> poster="<?php echo e($s->image_url); ?>" <?php endif; ?> muted loop playsinline preload="<?php echo e($loop->first ? 'auto' : 'none'); ?>" <?php if($loop->first): ?> autoplay <?php endif; ?>></video>
                        <?php elseif($s->image): ?>
                            <img src="<?php echo e($s->image_url); ?>" alt="" <?php if (! ($loop->first)): ?> loading="lazy" <?php endif; ?>>
                        <?php endif; ?>
                    </div>
                    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['wrap', 'hero__copy', 'hs-copy', 'hs-copy--center' => $s->align === 'center']); ?>">
                        <?php if($s->eyebrow): ?><span class="eyebrow eyebrow--light"><?php echo e($s->eyebrow); ?></span><?php endif; ?>
                        <?php if($loop->first): ?><h1 class="hs-title"><?php echo fancy($s->title); ?></h1><?php else: ?><p class="hs-title" role="heading" aria-level="2"><?php echo fancy($s->title); ?></p><?php endif; ?>
                        <?php if($s->text): ?><p class="hero__lead"><?php echo e($s->text); ?></p><?php endif; ?>
                        <div class="hero__cta">
                            <?php if($s->cta1_label): ?><a href="<?php echo e(url($s->cta1_link ?: '/shop')); ?>" class="btn btn--ember"><span><?php echo e($s->cta1_label); ?></span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a><?php endif; ?>
                            <?php if($s->cta2_label): ?><a href="<?php echo e(url($s->cta2_link ?: '/trips')); ?>" class="btn btn--ghost" style="color:var(--bone)"><span><?php echo e($s->cta2_label); ?></span></a><?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="hero__shade"></div>
            <?php if($slides->count() > 1): ?>
                <div class="hs-controls wrap">
                    <div class="hs-bars">
                        <?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button type="button" class="hs-bar" data-go="<?php echo e($loop->index); ?>" aria-label="Show slide <?php echo e($loop->iteration); ?>"><i></i></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <span class="hs-count mono"><b data-hs-current>01</b> / <?php echo e(str_pad($slides->count(), 2, '0', STR_PAD_LEFT)); ?></span>
                    <button type="button" class="hs-arrow" data-prev aria-label="Previous slide"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow','style' => 'transform:rotate(180deg)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow','style' => 'transform:rotate(180deg)']); ?>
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
                    <button type="button" class="hs-arrow" data-next aria-label="Next slide"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                    <button type="button" class="hs-arrow" data-pause aria-label="Pause slideshow"><span class="hs-pause-ic"></span></button>
                </div>
            <?php endif; ?>
        <?php elseif($bgMode === 'video' && $bgVideo): ?>
            <video class="hero__media" src="<?php echo e(media($bgVideo)); ?>" <?php if($bgImage): ?> poster="<?php echo e(media($bgImage)); ?>" <?php endif; ?> autoplay muted loop playsinline aria-hidden="true"></video>
        <?php elseif($bgMode === 'image' && $bgImage): ?>
            <img class="hero__media" src="<?php echo e(media($bgImage)); ?>" alt="" aria-hidden="true" data-parallax="10">
        <?php else: ?>
            
            <?php
                $sceneSrc = $bgVideo ? media($bgVideo) : media($bgImage ?: setting('default_photo'));
            ?>
            <?php if($bgImage || setting('default_photo')): ?><img class="hero__media" src="<?php echo e(media($bgImage ?: setting('default_photo'))); ?>" alt="" aria-hidden="true"><?php endif; ?>
            <div class="hero__scene" data-hero-scene data-src="<?php echo e($sceneSrc); ?>" data-type="<?php echo e($bgVideo ? 'video' : 'image'); ?>" data-poster="<?php echo e(media($bgImage)); ?>" aria-hidden="true"></div>
        <?php endif; ?>
        <?php if (! ($useSlider)): ?>
        <div class="hero__shade"></div>
        <div class="wrap hero__copy" data-hero-copy>
            <?php if(content('home_hero.eyebrow')): ?><span class="eyebrow eyebrow--light"><?php echo e(content('home_hero.eyebrow')); ?></span><?php endif; ?>
            <h1 data-split data-delay="0.5"><?php echo fancy(content('home_hero.title')); ?></h1>
            <?php if(content('home_hero.text')): ?><p class="hero__lead"><?php echo e(content('home_hero.text')); ?></p><?php endif; ?>
            <div class="hero__cta">
                <?php if(content('home_hero.cta1_label')): ?><a href="<?php echo e(url(content('home_hero.cta1_link') ?: '/shop')); ?>" class="btn btn--ember" data-magnetic><span><?php echo e(content('home_hero.cta1_label')); ?></span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a><?php endif; ?>
                <?php if(content('home_hero.cta2_label')): ?><a href="<?php echo e(url(content('home_hero.cta2_link') ?: '/trips')); ?>" class="btn btn--ghost" style="color:var(--bone)"><span><?php echo e(content('home_hero.cta2_label')); ?></span></a><?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        <div class="hero__meta">
            <div class="wrap">
                <div class="hero__coords">
                    <?php $__currentLoopData = content('home_hero.meta'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span><?php echo e($m['label'] ?? ''); ?><b><?php echo e($m['value'] ?? ''); ?></b></span>
                        <?php if($i === 0 && $featuredTrip && content('home_hero.show_next_trip')): ?>
                            <span>Next trip<b><?php echo e($featuredTrip->start_date?->format('j M') ?? 'Soon'); ?> · <?php echo e(Str::limit($featuredTrip->title, 26)); ?></b></span>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php if(content('home_hero.scroll_label')): ?><div class="scroll-cue"><i></i><?php echo e(content('home_hero.scroll_label')); ?></div><?php endif; ?>
            </div>
        </div>
    </section>

    
    <?php if(content('home_strip.show') && content('home_strip.items')): ?>
        <div class="strip" aria-hidden="true">
            <div class="strip__track" data-marquee="38">
                <?php $__currentLoopData = content('home_strip.items'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($s); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if(content('home_promise.show')): ?>
        <section class="section">
            <div class="wrap">
                <div class="promise">
                    <div data-reveal>
                        <span class="eyebrow"><?php echo e(content('home_promise.eyebrow')); ?></span>
                        <h2><?php echo fancy(content('home_promise.title')); ?></h2>
                        <p class="promise__lead"><?php echo e(content('home_promise.text')); ?></p>
                        <?php if(content('home_promise.link_label')): ?><a href="<?php echo e(url(content('home_promise.link_url') ?: '/about')); ?>" class="link-arrow"><?php echo e(content('home_promise.link_label')); ?> <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a><?php endif; ?>
                    </div>
                    <div class="pillars" data-reveal data-reveal-stagger>
                        <?php $__currentLoopData = content('home_promise.pillars'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="pillar"><span class="pillar__n"><?php echo e(str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)); ?></span><div><h3><?php echo e($p['title'] ?? ''); ?></h3><p><?php echo e($p['text'] ?? ''); ?></p></div></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php if(content('home_promise.stats_show')): ?>
                    <div class="stats" data-reveal data-reveal-stagger>
                        <?php $__currentLoopData = content('home_promise.stats'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $val = strtr($s['value'] ?? '', $counts);
                                preg_match('/^(\D*)(\d[\d,]*)(.*)$/', $val, $m);
                            ?>
                            <div class="stat">
                                <b><?php if($m): ?><?php echo e($m[1]); ?><span data-count="<?php echo e(str_replace(',', '', $m[2])); ?>">0</span><?php echo e($m[3]); ?><?php else: ?><?php echo e($val); ?><?php endif; ?></b>
                                <span><?php echo e($s['label'] ?? ''); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if(content('home_gear.show')): ?>
        <section class="section section--bone">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow"><?php echo e(content('home_gear.eyebrow')); ?></span><h2><?php echo fancy(content('home_gear.title')); ?></h2></div>
                    <p><?php echo e(content('home_gear.text')); ?></p>
                </div>
                <?php if(content('home_gear.show_categories') && $categories->count()): ?>
                    <div class="cats" data-reveal data-reveal-stagger style="margin-bottom:48px">
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('shop', ['category' => $c->slug])); ?>" class="cat"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $c->icon ?: 'leaf']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($c->icon ?: 'leaf')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><div><b><?php echo e($c->name); ?></b><small><?php echo e($c->products_count); ?> items</small></div></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
                <div class="grid grid--4" data-reveal data-reveal-stagger>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $p]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($p)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div style="text-align:center;margin-top:48px"><a href="<?php echo e(route('shop')); ?>" class="btn"><span><?php echo e(content('home_gear.button')); ?></span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a></div>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if(content('home_steps.show')): ?>
        <section class="section section--dark on-dark" data-glow>
            <div class="wrap" style="position:relative;z-index:1">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow"><?php echo e(content('home_steps.eyebrow')); ?></span><h2><?php echo fancy(content('home_steps.title')); ?></h2></div>
                    <p><?php echo e(content('home_steps.text')); ?></p>
                </div>
                <div class="steps" data-reveal data-reveal-stagger>
                    <?php $__currentLoopData = content('home_steps.steps'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="step"><div class="step__dot"><?php echo e(str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)); ?></div><h3><?php echo e($s['title'] ?? ''); ?></h3><p><?php echo e($s['text'] ?? ''); ?></p><?php if(! empty($s['tag'])): ?><small><?php echo e($s['tag']); ?></small><?php endif; ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if(content('home_trips.show')): ?>
        <section class="section">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow"><?php echo e(content('home_trips.eyebrow')); ?></span><h2><?php echo fancy(content('home_trips.title')); ?></h2></div>
                    <a href="<?php echo e(route('trips')); ?>" class="link-arrow"><?php echo e(content('home_trips.link')); ?> <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                <?php if($trips->count()): ?>
                    <div class="grid grid--3" data-reveal data-reveal-stagger>
                        <?php $__currentLoopData = $trips->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginalf40af3336376e041603598099dbd5fdc = $component; } ?>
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
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="empty"><h3>New trips are being planned</h3><p>Join the list in the footer and we'll text you the moment dates drop.</p></div>
                <?php endif; ?>

                <?php if($featuredTrip && content('home_trips.preview_show')): ?>
                    <div class="two-col" style="margin-top:clamp(56px,8vw,110px);align-items:center">
                        <div data-reveal>
                            <span class="eyebrow"><?php echo e(content('home_trips.preview_eyebrow')); ?></span>
                            <h2 style="font-size:clamp(32px,4vw,54px);margin:16px 0 18px"><?php echo fancy(content('home_trips.preview_title')); ?></h2>
                            <p class="muted" style="max-width:44ch"><?php echo e(content('home_trips.preview_text')); ?></p>
                            <ul class="ticks" style="margin:24px 0 30px"><?php $__currentLoopData = content('home_trips.preview_points'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($pt); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
                            <a href="<?php echo e(route('trip', $featuredTrip)); ?>" class="btn"><span>View <?php echo e(Str::limit($featuredTrip->title, 28)); ?></span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                        <div class="trailmap" data-trailmap data-seed="<?php echo e($featuredTrip->slug); ?>" data-photo-src="<?php echo e($featuredTrip->image_url ?: setting('default_photo')); ?>" style="--photo:url('<?php echo e($featuredTrip->image_url ?: setting('default_photo')); ?>')" data-reveal>
                            <span class="trailmap__label" data-trailmap-label><?php echo e($featuredTrip->destination?->name ?? 'Summit'); ?> <?php echo e($featuredTrip->elevation ? '· '.$featuredTrip->elevation : ''); ?></span>
                            <div class="trailmap__hud"><span><?php echo e($featuredTrip->title); ?></span><span><?php if($featuredTrip->distance): ?>Distance <b><?php echo e($featuredTrip->distance); ?></b> · <?php endif; ?> Level <b><?php echo e(ucfirst($featuredTrip->difficulty)); ?></b></span></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if(content('home_peaks.show') && $peaks->count() > 1): ?>
        <?php ($maxM = $peaks->max('metres')); ?>
        <section class="section section--dark on-dark" data-glow>
            <div class="wrap" style="position:relative;z-index:1">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow"><?php echo e(content('home_peaks.eyebrow')); ?></span><h2><?php echo fancy(content('home_peaks.title')); ?></h2></div>
                    <p><?php echo e(content('home_peaks.text')); ?></p>
                </div>
                <div class="peaks" data-reveal data-reveal-stagger>
                    <?php $__currentLoopData = $peaks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($diff = $p->trips->pluck('difficulty')->unique()->map(fn ($d) => ucfirst($d))->implode(' · ')); ?>
                        <a href="<?php echo e(route('destinations.show', $p)); ?>" class="peak" style="--h:<?php echo e(max(18, round($p->metres / $maxM * 100))); ?>%" tabindex="0">
                            <span class="peak__label"><b><?php echo e($p->name); ?></b><?php echo e(number_format($p->metres)); ?> m</span>
                            <span class="peak__shape"></span>
                            <span class="peak__card"><b><?php echo e($p->name); ?></b><?php echo e($p->region); ?><br><?php echo e(number_format($p->metres)); ?> m · <?php echo e($p->trips_count); ?> <?php echo e(Str::plural('trip', $p->trips_count)); ?><?php if($diff): ?><br><?php echo e($diff); ?><?php endif; ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-top:28px">
                    <a href="<?php echo e(route('calendar')); ?>" class="btn btn--light"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span>Expedition calendar</span></a>
                    <a href="<?php echo e(route('trips')); ?>" class="link-arrow" style="color:var(--bone)">All trips <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
            </div>
        </section>
    <?php endif; ?>

    
    <?php if(content('home_hire.show') && $rentals->count()): ?>
        <section class="section section--pine on-dark">
            <div class="wrap hire">
                <div data-reveal>
                    <span class="eyebrow"><?php echo e(content('home_hire.eyebrow')); ?></span>
                    <h2 style="font-size:clamp(36px,5vw,66px);margin:16px 0 20px"><?php echo fancy(content('home_hire.title')); ?></h2>
                    <p style="color:var(--sage);max-width:42ch"><?php echo e(content('home_hire.text')); ?></p>
                    <a href="<?php echo e(route('rentals')); ?>" class="btn btn--light" style="margin-top:16px"><span><?php echo e(content('home_hire.button')); ?></span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                <div class="hire__list" data-reveal data-reveal-stagger>
                    <?php $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('product', $r)); ?>#hire" class="hire-row">
                            <div class="media"><?php if($r->image_url): ?><img src="<?php echo e($r->image_url); ?>" alt=""><?php else: ?><?php if (isset($component)) { $__componentOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.gear-art','data' => ['product' => $r]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('gear-art'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($r)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f)): ?>
<?php $attributes = $__attributesOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f; ?>
<?php unset($__attributesOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f)): ?>
<?php $component = $__componentOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f; ?>
<?php unset($__componentOriginalb4dfc5f56b7a0d9a21d7b345b88ba55f); ?>
<?php endif; ?><?php endif; ?></div>
                            <div><b><?php echo e($r->name); ?></b><small>Deposit <?php echo e(ugx($r->rent_deposit ?? 0)); ?>, refunded on return</small></div>
                            <div class="price"><?php echo e(number_format($r->rent_price_per_day)); ?><small>UGX / DAY</small></div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if(content('home_vehicles.show')): ?>
        <section class="section--tight">
            <div class="wrap">
                <div class="cta-band" style="background:var(--ink);grid-template-columns:1.2fr 1fr" data-reveal>
                    <?php if (isset($component)) { $__componentOriginal7ac9c8b05042cd39e5ac5d328734921a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.topo','data' => ['seed' => 'vehicles']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('topo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['seed' => 'vehicles']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a)): ?>
<?php $attributes = $__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a; ?>
<?php unset($__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7ac9c8b05042cd39e5ac5d328734921a)): ?>
<?php $component = $__componentOriginal7ac9c8b05042cd39e5ac5d328734921a; ?>
<?php unset($__componentOriginal7ac9c8b05042cd39e5ac5d328734921a); ?>
<?php endif; ?>
                    <div>
                        <span class="eyebrow eyebrow--light"><?php echo e(content('home_vehicles.eyebrow')); ?></span>
                        <h2 style="margin-top:16px;font-size:clamp(30px,4vw,52px)"><?php echo fancy(content('home_vehicles.title')); ?></h2>
                        <p style="margin-top:14px"><?php echo e(content('home_vehicles.text')); ?></p>
                        <a href="<?php echo e(route('vehicles')); ?>" class="btn btn--light"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'truck']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'truck']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span><?php echo e(content('home_vehicles.button')); ?></span></a>
                    </div>
                    <div class="grid" style="gap:10px">
                        <?php $__empty_1 = true; $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="hire-row" style="grid-template-columns:1fr auto"><div><b><?php echo e($v->name); ?></b><small><?php echo e($v->seats); ?> seats<?php echo e($v->with_driver ? ' · with driver' : ''); ?></small></div><div class="price"><?php echo e($v->is_available ? ($v->price_per_day ? number_format($v->price_per_day) : 'Ask') : 'Soon'); ?><?php if($v->is_available && $v->price_per_day): ?><small>UGX / DAY</small><?php endif; ?></div></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="hire-row" style="grid-template-columns:1fr"><div><b>Fleet coming soon</b><small>Call or WhatsApp to arrange transport.</small></div></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if(content('home_destinations.show') && $destinations->count()): ?>
        <section class="section">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow"><?php echo e(content('home_destinations.eyebrow')); ?></span><h2><?php echo fancy(content('home_destinations.title')); ?></h2></div>
                    <a href="<?php echo e(route('destinations')); ?>" class="link-arrow">All destinations <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                <div class="dest-grid" data-reveal data-reveal-stagger>
                    <?php $__currentLoopData = $destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('destinations.show', $d)); ?>" class="dest"><?php if (isset($component)) { $__componentOriginal01fba5c3fd54b636a2e82ee391a61484 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal01fba5c3fd54b636a2e82ee391a61484 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.media','data' => ['src' => $d->image_url,'seed' => $d->slug,'alt' => $d->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($d->image_url),'seed' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($d->slug),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($d->name)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal01fba5c3fd54b636a2e82ee391a61484)): ?>
<?php $attributes = $__attributesOriginal01fba5c3fd54b636a2e82ee391a61484; ?>
<?php unset($__attributesOriginal01fba5c3fd54b636a2e82ee391a61484); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal01fba5c3fd54b636a2e82ee391a61484)): ?>
<?php $component = $__componentOriginal01fba5c3fd54b636a2e82ee391a61484; ?>
<?php unset($__componentOriginal01fba5c3fd54b636a2e82ee391a61484); ?>
<?php endif; ?><div><small><?php echo e($d->region); ?> <?php if($d->altitude): ?>· <?php echo e($d->altitude); ?><?php endif; ?></small><h3><?php echo e($d->name); ?></h3></div></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if(content('home_campsites.show') && $campsites->count()): ?>
        <section class="section section--bone">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow"><?php echo e(content('home_campsites.eyebrow')); ?></span><h2><?php echo fancy(content('home_campsites.title')); ?></h2></div>
                    <p><?php echo e(content('home_campsites.text')); ?></p>
                </div>
                <div class="grid grid--3" data-reveal data-reveal-stagger>
                    <?php $__currentLoopData = $campsites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('campsite', $c)); ?>" class="post-card">
                            <?php if (isset($component)) { $__componentOriginal01fba5c3fd54b636a2e82ee391a61484 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal01fba5c3fd54b636a2e82ee391a61484 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.media','data' => ['src' => $c->image_url,'seed' => $c->slug,'alt' => $c->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($c->image_url),'seed' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($c->slug),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($c->name)]); ?>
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
                            <div class="meta-line"><span><?php echo e($c->location); ?></span><span>Up to <?php echo e($c->max_guests); ?> / pitch</span></div>
                            <h3><?php echo e($c->name); ?></h3><p><?php echo e(Str::limit($c->summary, 110)); ?></p>
                            <b><?php echo e(ugx($c->price_per_night)); ?> <span class="muted" style="font-weight:500">/ night</span></b>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if(content('home_clubs.show')): ?>
        <section class="section">
            <div class="wrap clubs-band">
                <div data-reveal>
                    <span class="eyebrow"><?php echo e(content('home_clubs.eyebrow')); ?></span>
                    <h2 style="font-size:clamp(34px,4.6vw,62px);margin:16px 0 18px"><?php echo fancy(content('home_clubs.title')); ?></h2>
                    <p class="muted" style="max-width:48ch"><?php echo e(content('home_clubs.text')); ?></p>
                    <div class="club-perks"><?php $__currentLoopData = content('home_clubs.perks'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="club-perk"><b><?php echo e($p['value'] ?? ''); ?></b><span><?php echo e($p['label'] ?? ''); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                    <a href="<?php echo e(route('partners')); ?>" class="btn btn--ember"><span><?php echo e(content('home_clubs.button')); ?></span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                <div data-reveal>
                    <?php if($clubs->count()): ?>
                        <p class="eyebrow" style="margin-bottom:18px"><?php echo e(content('home_clubs.list_title')); ?></p>
                        <div class="club-logos">
                            <?php $__currentLoopData = $clubs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $club): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="club-chip"><i><?php if($club->image_url): ?><img src="<?php echo e($club->image_url); ?>" alt=""><?php else: ?><?php echo e(Str::upper(Str::substr($club->name, 0, 2))); ?><?php endif; ?></i><?php echo e($club->name); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                    <div class="trailmap trailmap--light" style="margin-top:28px;aspect-ratio:16/11;--photo:url('<?php echo e(media(content('page_clubs.image')) ?: setting('default_photo')); ?>')" data-trailmap data-theme="light" data-seed="clubs-<?php echo e(now()->format('W')); ?>" data-photo-src="<?php echo e(media(content('page_clubs.image')) ?: setting('default_photo')); ?>">
                        <span class="trailmap__label" data-trailmap-label><?php echo e(content('home_clubs.map_label')); ?></span>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if(content('home_testimonials.show') && $testimonials->count()): ?>
        <section class="section section--bone">
            <div class="wrap">
                <div class="section-head" data-reveal><div><span class="eyebrow"><?php echo e(content('home_testimonials.eyebrow')); ?></span><h2><?php echo fancy(content('home_testimonials.title')); ?></h2></div></div>
                <div class="quotes" data-reveal data-reveal-stagger>
                    <?php $__currentLoopData = $testimonials->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <figure class="quote">
                            <span class="stars"><?php echo e(str_repeat('★', $q->rating)); ?></span>
                            <blockquote><?php echo e($q->quote); ?></blockquote>
                            <footer><span class="av"><?php if($q->image_url): ?><img src="<?php echo e($q->image_url); ?>" alt=""><?php else: ?><?php echo e(Str::substr($q->name, 0, 1)); ?><?php endif; ?></span><span><b><?php echo e($q->name); ?></b><small><?php echo e($q->role); ?></small></span></footer>
                        </figure>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if(content('home_journal.show') && $posts->count()): ?>
        <section class="section">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow"><?php echo e(content('home_journal.eyebrow')); ?></span><h2><?php echo fancy(content('home_journal.title')); ?></h2></div>
                    <a href="<?php echo e(route('blog')); ?>" class="link-arrow">Read the journal <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
                <div class="grid grid--3" data-reveal data-reveal-stagger>
                    <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('blog.show', $post)); ?>" class="post-card">
                            <?php if (isset($component)) { $__componentOriginal01fba5c3fd54b636a2e82ee391a61484 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal01fba5c3fd54b636a2e82ee391a61484 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.media','data' => ['src' => $post->image_url,'seed' => $post->slug,'alt' => $post->title]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('media'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post->image_url),'seed' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post->slug),'alt' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post->title)]); ?>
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
                            <div class="meta-line"><span><?php echo e($post->category); ?></span><span><?php echo e($post->published_at?->format('j M Y')); ?></span></div>
                            <h3><?php echo e($post->title); ?></h3><p><?php echo e(Str::limit($post->excerpt, 120)); ?></p>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    
    <?php if(content('home_cta.show')): ?>
        <section class="section--tight" style="padding-bottom:clamp(72px,10vw,120px)">
            <div class="wrap">
                <div class="cta-band" data-reveal>
                    <?php if (isset($component)) { $__componentOriginal7ac9c8b05042cd39e5ac5d328734921a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.topo','data' => ['seed' => 'cta']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('topo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['seed' => 'cta']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a)): ?>
<?php $attributes = $__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a; ?>
<?php unset($__attributesOriginal7ac9c8b05042cd39e5ac5d328734921a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7ac9c8b05042cd39e5ac5d328734921a)): ?>
<?php $component = $__componentOriginal7ac9c8b05042cd39e5ac5d328734921a; ?>
<?php unset($__componentOriginal7ac9c8b05042cd39e5ac5d328734921a); ?>
<?php endif; ?>
                    <div><span class="eyebrow eyebrow--light"><?php echo e(content('home_cta.eyebrow')); ?></span><h2 style="margin-top:16px"><?php echo fancy(content('home_cta.title')); ?></h2></div>
                    <div>
                        <p><?php echo e(content('home_cta.text')); ?></p>
                        <div style="display:flex;gap:10px;flex-wrap:wrap">
                            <a href="<?php echo e(wa_link(content('home_cta.wa_message') ?? '')); ?>" target="_blank" rel="noopener" class="btn btn--wa"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span><?php echo e(content('home_cta.wa_button')); ?></span></a>
                            <?php if(setting('instagram') && content('home_cta.ig_button')): ?><a href="<?php echo e(setting('instagram')); ?>" target="_blank" rel="noopener" class="btn btn--ghost" style="color:var(--bone)"><span><?php echo e(content('home_cta.ig_button')); ?></span></a><?php endif; ?>
                        </div>
                    </div>
                </div>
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
<?php /**PATH C:\go-hiking\resources\views/site/home.blade.php ENDPATH**/ ?>