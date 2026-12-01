<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => null, 'description' => null, 'ogImage' => null, 'overHero' => false, 'bodyClass' => '', 'hideWa' => false, 'inlineErrors' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['title' => null, 'description' => null, 'ogImage' => null, 'overHero' => false, 'bodyClass' => '', 'hideWa' => false, 'inlineErrors' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <?php ($siteName = setting('site_name', 'Go Hiking')); ?>
    <title><?php echo e(isset($title) ? $title.' | '.$siteName : $siteName.' | '.setting('tagline', 'First hike. Right gear. Fair price.')); ?></title>
    <meta name="description" content="<?php echo e($description ?? 'Outdoor gear, gear hire, guided hikes and campsites in Uganda. Beginner-friendly, fairly priced, delivered to Kampala.'); ?>">
    <meta property="og:title" content="<?php echo e($title ?? $siteName); ?>">
    <meta property="og:description" content="<?php echo e($description ?? setting('tagline', 'First hike. Right gear. Fair price.')); ?>">
    <?php if(isset($ogImage)): ?><meta property="og:image" content="<?php echo e($ogImage); ?>"><?php endif; ?>
    <meta name="theme-color" content="#0e1f17">
    <link rel="icon" href="<?php echo e(setting('favicon') ? media(setting('favicon')) : "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230e1f17'/%3E%3Cpath d='M5 24l8-13 4 6 3-4 7 11z' fill='%23e07a2f'/%3E%3C/svg%3E"); ?>">
    <?php if(setting('favicon')): ?><link rel="apple-touch-icon" href="<?php echo e(media(setting('favicon'))); ?>"><?php endif; ?>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:500,600,700|instrument-serif:400,400i|manrope:400,500,600,700,800|jetbrains-mono:400,500&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="<?php echo e(setting('announcement') ? 'has-announce' : ''); ?> <?php echo e(setting('effects_3d', '0') === '1' ? 'fx-3d' : 'no-3d'); ?> <?php echo e($bodyClass ?? ''); ?>">
    <?php if(setting('announcement')): ?>
        <div class="announce"><?php echo e(setting('announcement')); ?></div>
    <?php endif; ?>

    <header class="header <?php echo e(($overHero ?? false) ? 'header--over' : ''); ?>" data-header>
        <div class="wrap header__in">
            <a href="<?php echo e(route('home')); ?>" class="brand" aria-label="<?php echo e($siteName); ?> home">
                <?php if (isset($component)) { $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand','data' => ['context' => 'auto']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['context' => 'auto']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925)): ?>
<?php $attributes = $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925; ?>
<?php unset($__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6328f0deb07a8bef5ad2cd5691beb925)): ?>
<?php $component = $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925; ?>
<?php unset($__componentOriginal6328f0deb07a8bef5ad2cd5691beb925); ?>
<?php endif; ?>
            </a>
            <nav class="nav" aria-label="Main">
                <a href="<?php echo e(route('shop')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('shop', 'product')]); ?>">Shop gear</a>
                <a href="<?php echo e(route('rentals')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('rentals')]); ?>">Hire</a>
                <a href="<?php echo e(route('trips')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('trips', 'trip')]); ?>">Trips</a>
                <a href="<?php echo e(route('calendar')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('calendar')]); ?>">Calendar</a>
                <a href="<?php echo e(route('campsites')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('campsites', 'campsite')]); ?>">Campsites</a>
                <a href="<?php echo e(route('destinations')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('destinations*')]); ?>">Destinations</a>
                <a href="<?php echo e(route('partners')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('partners')]); ?>">Clubs</a>
                <a href="<?php echo e(route('blog')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('blog*')]); ?>">Journal</a>
            </nav>
            <div class="header__actions">
                <a href="<?php echo e(auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('account')) : route('login')); ?>" class="icon-btn" aria-label="Account"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'user']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'user']); ?>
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
                <a href="<?php echo e(route('cart')); ?>" class="icon-btn" aria-label="Bag">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'bag']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bag']); ?>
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
                    <?php if($cartCount): ?><span class="badge"><?php echo e($cartCount); ?></span><?php endif; ?>
                </a>
                <a href="<?php echo e(route('trips')); ?>" class="btn btn--ember btn--sm" data-magnetic>Book a hike</a>
                <button class="icon-btn menu-toggle" data-menu-toggle aria-label="Menu" aria-expanded="false"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'menu']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'menu']); ?>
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
            </div>
        </div>
    </header>

    <div class="flash-stack">
        <?php if(session('success')): ?>
            <div class="flash" data-flash role="status"><span><?php echo e(session('success')); ?></span><button aria-label="Dismiss">&times;</button></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="flash flash--error" data-flash role="alert"><span><?php echo e(session('error')); ?></span><button aria-label="Dismiss">&times;</button></div>
        <?php endif; ?>
        <?php if($errors->any() && ! ($inlineErrors ?? false)): ?>
            <div class="flash flash--error" data-flash role="alert"><span><?php echo e($errors->first()); ?></span><button aria-label="Dismiss">&times;</button></div>
        <?php endif; ?>
    </div>

    <main>
        <?php echo e($slot); ?>

    </main>

    <footer class="footer">
        <div class="wrap">
            <div class="footer__top">
                <div>
                    <a href="<?php echo e(route('home')); ?>" class="brand">
                        <?php if (isset($component)) { $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand','data' => ['context' => 'dark']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['context' => 'dark']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925)): ?>
<?php $attributes = $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925; ?>
<?php unset($__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6328f0deb07a8bef5ad2cd5691beb925)): ?>
<?php $component = $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925; ?>
<?php unset($__componentOriginal6328f0deb07a8bef5ad2cd5691beb925); ?>
<?php endif; ?>
                    </a>
                    <p style="max-width:34ch"><?php echo e(setting('tagline', 'First hike. Right gear. Fair price.')); ?> <?php echo e(content('footer.about')); ?></p>
                    <form class="footer__news" method="POST" action="<?php echo e(route('subscribe')); ?>">
                        <?php echo csrf_field(); ?>
                        <input name="contact" placeholder="<?php echo e(content('footer.newsletter_placeholder')); ?>" aria-label="Email or phone" required>
                        <button>Join</button>
                    </form>
                    <div class="socials">
                        <?php $__currentLoopData = ['instagram', 'tiktok', 'facebook', 'x', 'youtube']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $net): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if(setting($net)): ?>
                                <a href="<?php echo e(setting($net)); ?>" target="_blank" rel="noopener" aria-label="<?php echo e(ucfirst($net)); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $net]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($net)]); ?>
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
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if(setting('whatsapp_number')): ?>
                            <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <h4>Explore</h4>
                    <ul>
                        <li><a href="<?php echo e(route('shop')); ?>">Shop gear</a></li>
                        <li><a href="<?php echo e(route('rentals')); ?>">Gear hire</a></li>
                        <li><a href="<?php echo e(route('trips')); ?>">Upcoming trips</a></li>
                        <li><a href="<?php echo e(route('campsites')); ?>">Campsites</a></li>
                        <li><a href="<?php echo e(route('calendar')); ?>">Expedition calendar</a></li>
                        <li><a href="<?php echo e(route('vehicles')); ?>">Vehicle hire</a></li>
                        <li><a href="<?php echo e(route('destinations')); ?>">Destinations</a></li>
                        <li><a href="<?php echo e(route('gallery')); ?>">Gallery</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Company</h4>
                    <ul>
                        <li><a href="<?php echo e(route('about')); ?>">Our story</a></li>
                        <li><a href="<?php echo e(route('partners')); ?>">Partner clubs</a></li>
                        <li><a href="<?php echo e(route('blog')); ?>">Journal</a></li>
                        <li><a href="<?php echo e(route('faq')); ?>">FAQ</a></li>
                        <li><a href="<?php echo e(route('inquire', ['type' => 'group'])); ?>">Group bookings</a></li>
                        <li><a href="<?php echo e(route('inquire', ['type' => 'corporate'])); ?>">Corporate trips</a></li>
                        <li><a href="<?php echo e(route('inquire')); ?>">Inquire</a></li>
                        <li><a href="<?php echo e(route('contact')); ?>">Contact</a></li>
                        <?php if(auth()->guard()->check()): ?><li><a href="<?php echo e(route('account')); ?>">My bookings</a></li><?php else: ?><li><a href="<?php echo e(route('register')); ?>">Create account</a></li><?php endif; ?>
                        <?php $__currentLoopData = $footerPages->where('slug', '!=', 'about'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a href="<?php echo e(route('page', $p->slug)); ?>"><?php echo e($p->title); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <div>
                    <h4>Visit / call</h4>
                    <ul>
                        <?php if(setting('address')): ?><li><?php echo e(setting('address')); ?></li><?php endif; ?>
                        <?php if(setting('opening_hours')): ?><li><?php echo e(setting('opening_hours')); ?></li><?php endif; ?>
                        <?php if(setting('contact_phone')): ?><li><a href="tel:<?php echo e(setting('contact_phone')); ?>"><?php echo e(setting('contact_phone')); ?></a></li><?php endif; ?>
                        <?php if(setting('contact_email')): ?><li><a href="mailto:<?php echo e(setting('contact_email')); ?>"><?php echo e(setting('contact_email')); ?></a></li><?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="footer__giant" aria-hidden="true"><?php echo e($siteName); ?></div>
            <div class="footer__bottom">
                <span>&copy; <?php echo e(date('Y')); ?> <?php echo e($siteName); ?>. Kampala, Uganda.</span>
                <span class="mono"><?php echo e(content('footer.coordinates')); ?></span>
            </div>
        </div>
    </footer>

    <?php if(setting('whatsapp_number') && ! ($hideWa ?? false)): ?>
        <a href="<?php echo e(wa_link('Hi '.$siteName.', I have a question')); ?>" class="wa-float" target="_blank" rel="noopener"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span><?php echo e(content('footer.wa_float')); ?></span></a>
    <?php endif; ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\go-hiking\resources\views/components/layouts/site.blade.php ENDPATH**/ ?>