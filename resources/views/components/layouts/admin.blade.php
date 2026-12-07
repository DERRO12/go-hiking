@props(['title' => 'Admin'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} · {{ setting('site_name', 'Tefxia Outdoors') }} admin</title>
    @if (setting('favicon'))<link rel="icon" href="{{ media(setting('favicon')) }}">@endif
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:600,700|manrope:400,500,600,700|jetbrains-mono:400,500&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
@php
    $unread = \App\Models\ContactMessage::where('is_read', false)->count();
    $pending = \App\Models\Order::where('payment_status', 'unpaid')->where('status', '!=', 'cancelled')->count();
@endphp
<div class="adm">
    <aside class="side">
        <a href="{{ route('admin.dashboard') }}" class="brand">
            <x-brand context="dark"/>
        </a>
        <a href="{{ route('admin.dashboard') }}" @class(['on' => request()->routeIs('admin.dashboard')])><x-icon name="grid"/>Dashboard</a>
        <a href="{{ route('admin.orders') }}" @class(['on' => request()->routeIs('admin.orders*')])><x-icon name="bag"/>Orders &amp; bookings @if ($pending)<span class="count">{{ $pending }}</span>@endif</a>
        @foreach (\App\Admin\Resources::nav() as $group => $items)
            <h6>{{ $group }}</h6>
            @foreach ($items as $i)
                <a href="{{ route('admin.resource.index', $i['key']) }}" @class(['on' => request()->route('resource') === $i['key']])><x-icon :name="$i['icon']"/>{{ $i['label'] }}@if ($i['key'] === 'contact_messages' && $unread)<span class="count">{{ $unread }}</span>@endif</a>
            @endforeach
            @if ($group === 'Growth')
                <a href="{{ route('admin.commissions') }}" @class(['on' => request()->routeIs('admin.commissions')])><x-icon name="cash"/>Commissions</a>
            @endif
        @endforeach
        <h6>Website</h6>
        <a href="{{ route('admin.content') }}" @class(['on' => request()->routeIs('admin.content')])><x-icon name="edit"/>Page content</a>
        <h6>System</h6>
        <a href="{{ route('admin.sms') }}" @class(['on' => request()->routeIs('admin.sms')])><x-icon name="sms"/>SMS</a>
        <a href="{{ route('admin.settings') }}" @class(['on' => request()->routeIs('admin.settings')])><x-icon name="cog"/>Settings</a>
        <a href="{{ route('home') }}" target="_blank"><x-icon name="external"/>View site</a>
    </aside>
    <div class="main">
        <div class="top">
            <span class="mono muted">{{ now()->format('l, j F Y') }}</span>
            <div style="display:flex;gap:10px;align-items:center">
                <span style="font-weight:700">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn--ghost btn--sm"><x-icon name="logout"/>Log out</button></form>
            </div>
        </div>
        <div class="content">
            @if (session('success'))<div class="flash">{{ session('success') }}</div>@endif
            @if (session('error'))<div class="flash flash--err">{{ session('error') }}</div>@endif
            @if ($errors->any())<div class="flash flash--err">{{ $errors->first() }}</div>@endif
            {{ $slot }}
        </div>
    </div>
</div>
</body>
</html>
