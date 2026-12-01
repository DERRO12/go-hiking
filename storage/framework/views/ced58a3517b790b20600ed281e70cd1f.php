<?php if (isset($component)) { $__componentOriginalfefb4fd9b7004fa65f70c415ac76903e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfefb4fd9b7004fa65f70c415ac76903e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.site','data' => ['title' => $category?->name ?? 'Shop gear','overHero' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.site'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($category?->name ?? 'Shop gear'),'over-hero' => true]); ?>
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['section' => 'page_shop','crumb' => ''.e($category?->name ?? 'Shop').'','title' => $category ? e($category->name) : null,'text' => $category?->description]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['section' => 'page_shop','crumb' => ''.e($category?->name ?? 'Shop').'','title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($category ? e($category->name) : null),'text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($category?->description)]); ?>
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

    <section class="section--tight">
        <div class="wrap listing">
            <aside class="filters">
                <form method="GET" action="<?php echo e(route('shop')); ?>">
                    <?php if($category): ?><input type="hidden" name="category" value="<?php echo e($category->slug); ?>"><?php endif; ?>
                    <div class="field"><label for="q">Search</label><input id="q" class="input" name="q" value="<?php echo e(request('q')); ?>" placeholder="Tent, boots, jacket…"></div>
                </form>
                <div>
                    <h4>Categories</h4>
                    <div class="filter-list">
                        <a href="<?php echo e(route('shop', request()->except('category', 'page'))); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => ! $category]); ?>">All gear</a>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('shop', array_merge(request()->except('page'), ['category' => $c->slug]))); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => $category?->id === $c->id]); ?>"><?php echo e($c->name); ?> <small><?php echo e($c->products_count); ?></small></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <div>
                    <h4>Experience</h4>
                    <div class="filter-list">
                        <?php $__currentLoopData = ['' => 'Any level', 'beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'pro' => 'Pro']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('shop', array_merge(request()->except('page'), ['level' => $k ?: null]))); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request('level', '') === $k]); ?>"><?php echo e($v); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <div>
                    <h4>Specials</h4>
                    <div class="filter-list">
                        <a href="<?php echo e(route('shop', array_merge(request()->except('page', 'deals'), request('deals') ? [] : ['deals' => 1]))); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request('deals')]); ?>">Deals &amp; clearance</a>
                        <a href="<?php echo e(route('shop', array_merge(request()->except('page', 'condition'), request('condition') === 'used' ? [] : ['condition' => 'used']))); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request('condition') === 'used']); ?>">Second Life (pre-loved)</a>
                    </div>
                </div>
                <div>
                    <h4>Availability</h4>
                    <div class="filter-list">
                        <?php $__currentLoopData = ['' => 'Everything', 'in_stock' => 'In stock now', 'preorder' => 'Pre-order']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('shop', array_merge(request()->except('page'), ['availability' => $k ?: null]))); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request('availability', '') === $k]); ?>"><?php echo e($v); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </aside>
            <div>
                <div class="toolbar">
                    <span class="toolbar__count"><?php echo e($products->total()); ?> <?php echo e(Str::plural('item', $products->total())); ?></span>
                    <div class="chips">
                        <?php $__currentLoopData = ['' => 'Featured', 'new' => 'Newest', 'price_asc' => 'Price: low', 'price_desc' => 'Price: high']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a class="chip <?php if(request('sort', '') === $k): ?> is-active <?php endif; ?>" href="<?php echo e(route('shop', array_merge(request()->except('page'), ['sort' => $k ?: null]))); ?>"><?php echo e($v); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php if($products->count()): ?>
                    <div class="grid grid--3" data-reveal data-reveal-stagger>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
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
<?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php echo e($products->links()); ?>

                <?php else: ?>
                    <div class="empty"><h3>Nothing here yet</h3><p>Can't find it? Message us on WhatsApp and we'll source it for you.</p><a class="btn btn--wa" href="<?php echo e(wa_link('Hi, can you source: '.request('q'))); ?>" target="_blank" rel="noopener"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span>Ask us to source it</span></a></div>
                <?php endif; ?>
            </div>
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
<?php /**PATH C:\go-hiking\resources\views/site/shop.blade.php ENDPATH**/ ?>