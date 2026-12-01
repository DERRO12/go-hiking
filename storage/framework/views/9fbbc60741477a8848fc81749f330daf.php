<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name']));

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

foreach (array_filter((['name']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
$paths = [
    'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'arrow-ur' => '<path d="M7 17L17 7M8 7h9v9"/>',
    'bag' => '<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6a3 3 0 016 0v2"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
    'menu' => '<path d="M4 8h16M4 16h16"/>',
    'close' => '<path d="M6 6l12 12M18 6L6 18"/>',
    'search' => '<circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4-4"/>',
    'check' => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
    'tent' => '<path d="M12 4L2.5 20h19L12 4z"/><path d="M12 4l-3.5 16M12 4l3.5 16"/><path d="M10 20l2-5 2 5"/>',
    'backpack' => '<path d="M7 8a5 5 0 0110 0v12H7V8z"/><path d="M9 4.5V3h6v1.5"/><path d="M7 13h10M10 16h4"/>',
    'boot' => '<path d="M6 3h6v8l6 3a3 3 0 012 3v2H4V3h2z"/><path d="M4 19h16M8 7h4"/>',
    'jacket' => '<path d="M8 3l4 3 4-3 4 4-2 3v11H6V10L4 7l4-4z"/><path d="M12 6v15"/>',
    'stove' => '<path d="M6 14h12M8 14v6M16 14v6"/><path d="M12 4c2 2.5 3 4 3 6a3 3 0 01-6 0c0-2 1-3.5 3-6z"/>',
    'lamp' => '<path d="M9 4h6l1 5H8l1-5z"/><rect x="8" y="9" width="8" height="10" rx="2"/><path d="M12 12v4"/>',
    'bottle' => '<path d="M10 2h4v3l1.5 2v13a2 2 0 01-2 2h-3a2 2 0 01-2-2V7L10 5V2z"/><path d="M8.5 12h7"/>',
    'compass' => '<circle cx="12" cy="12" r="9"/><path d="M15.5 8.5l-2 5-5 2 2-5 5-2z"/>',
    'sleep' => '<path d="M3 17h18v3M3 20v-9a3 3 0 013-3h2"/><path d="M8 13h13a0 0 0 010 0v4"/><circle cx="6.5" cy="12.5" r="1.5"/>',
    'mountain' => '<path d="M2 20L9 7l4 7 3-4 6 10H2z"/><path d="M7.5 10l1.5 1.5L11 10"/>',
    'pin' => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0114 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
    'calendar' => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c1-3.5 3.5-5 6.5-5s5.5 1.5 6.5 5"/><path d="M16 4.5a3.5 3.5 0 010 7M18 15c2 .7 3 2.3 3.5 5"/>',
    'truck' => '<path d="M2 6h12v10H2zM14 10h4l3 3v3h-7"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
    'ship' => '<path d="M3 15l2 5h14l2-5H3z"/><path d="M6 15V9h12v6M12 4v5"/>',
    'shield' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
    'tag' => '<path d="M3 12V4h8l10 10-8 8L3 12z"/><circle cx="7.5" cy="8.5" r="1.5"/>',
    'percent' => '<path d="M19 5L5 19"/><circle cx="7" cy="7" r="2.5"/><circle cx="17" cy="17" r="2.5"/>',
    'phone' => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 006 6L16 13l5 2v4a2 2 0 01-2 2A16 16 0 013 5a2 2 0 012-2z"/>',
    'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
    'whatsapp' => '<path d="M3.5 20.5l1.3-4.4A8.5 8.5 0 1112 20.5a8.4 8.4 0 01-4.2-1.1l-4.3 1.1z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.6-2-1-1 .9a4.5 4.5 0 01-2.8-2.8l.9-1-1-2L9 8.5z"/>',
    'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".6" fill="currentColor"/>',
    'tiktok' => '<path d="M14 3v11.5a3.5 3.5 0 11-3.5-3.5"/><path d="M14 3c.5 2.8 2.3 4.5 5 4.8"/>',
    'facebook' => '<path d="M14 21v-8h3l.5-3.5H14V7.5c0-1 .4-1.8 1.9-1.8h1.8V2.6A23 23 0 0015 2.5c-2.6 0-4.4 1.6-4.4 4.6v2.4H7.7V13h2.9v8"/>',
    'x' => '<path d="M4 4l16 16M20 4L4 20"/>',
    'youtube' => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="M10 9.5v5l4.5-2.5L10 9.5z"/>',
    'fire' => '<path d="M12 3c3 3.5 6 6.5 6 10.5a6 6 0 01-12 0c0-2.5 1.5-4.5 3-6 0 2 1 3.5 2.5 3.5C11.5 8 11 5.5 12 3z"/>',
    'leaf' => '<path d="M5 19C5 10 10 4 20 4c0 10-6 15-15 15z"/><path d="M5 19l8-8"/>',
    'route' => '<circle cx="6" cy="18" r="2.5"/><circle cx="18" cy="6" r="2.5"/><path d="M8.5 18H16a3 3 0 000-6H8a3 3 0 010-6h7.5"/>',
    'trend' => '<path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/>',
    'star' => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3z"/>',
    'logout' => '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/>',
    'grid' => '<rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/>',
    'cog' => '<circle cx="12" cy="12" r="3"/><path d="M12 2.5v3M12 18.5v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2.5 12h3M18.5 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/>',
    'chat' => '<path d="M4 5h16v11H9l-5 4V5z"/>',
    'book' => '<path d="M4 5a2 2 0 012-2h13v16H6a2 2 0 00-2 2V5z"/><path d="M4 19a2 2 0 012-2h13"/>',
    'file' => '<path d="M6 3h8l4 4v14H6V3z"/><path d="M14 3v4h4"/>',
    'quote' => '<path d="M5 18c2-1 3-3 3-6H5V6h6v6c0 4-2 6.5-6 7M13 18c2-1 3-3 3-6h-3V6h6v6c0 4-2 6.5-6 7"/>',
    'help' => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 015 0c0 1.8-2.5 2-2.5 4M12 17h.01"/>',
    'image' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M3 18l5-5 4 4 3-3 6 6"/>',
    'inbox' => '<path d="M3 13l3-8h12l3 8v6H3v-6z"/><path d="M3 13h5l1 2h6l1-2h5"/>',
    'cash' => '<rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 9v.01M18 15v.01"/>',
    'plus' => '<path d="M12 5v14M5 12h14"/>',
    'edit' => '<path d="M4 20h4L19 9l-4-4L4 16v4z"/>',
    'trash' => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
    'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
    'sms' => '<path d="M4 5h16v11H9l-5 4V5z"/><path d="M8 10h.01M12 10h.01M16 10h.01"/>',
    'external' => '<path d="M14 4h6v6M20 4l-9 9M18 14v6H4V6h6"/>',
];
?>
<svg <?php echo e($attributes->merge(['class' => 'ic ic-'.$name, 'stroke-width' => '1.7'])); ?> viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $paths[$name] ?? $paths['leaf']; ?></svg>
<?php /**PATH C:\go-hiking\resources\views/components/icon.blade.php ENDPATH**/ ?>