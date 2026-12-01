@props(['trip'])
<a href="{{ route('trip', $trip) }}" class="t-card" data-tilt>
    <div class="media">
        @if ($trip->image_url)
            <img src="{{ $trip->image_url }}" alt="{{ $trip->title }}" loading="lazy">
        @else
            <x-scene-art :seed="$trip->slug"/>
        @endif
    </div>
    <div class="t-card__top">
        @if ($trip->start_date)
            <div class="t-card__date"><b>{{ $trip->start_date->format('d') }}</b><span>{{ $trip->start_date->format('M Y') }}</span></div>
        @else
            <span class="tag">Flexible dates</span>
        @endif
        <span class="tag tag--ghost" style="color:var(--bone);border-color:rgba(243,240,231,.35)">{{ $trip->type_label }}</span>
    </div>
    <div class="t-card__body">
        <div class="t-card__meta">
            <span>{{ $trip->destination?->name ?? 'Uganda' }}</span>
            <span>{{ $trip->duration_days }} {{ Str::plural('day', $trip->duration_days) }}</span>
            @if ($trip->distance)<span>{{ $trip->distance }}</span>@endif
        </div>
        <h3>{{ $trip->title }}</h3>
        <div style="display:flex;align-items:center;gap:10px;font-size:13px;color:var(--sage)">
            <span class="diff">@for ($i = 1; $i <= 4; $i++)<i class="{{ $i <= $trip->difficulty_level ? 'on' : '' }}"></i>@endfor</span>
            {{ ucfirst($trip->difficulty) }}
        </div>
        <div class="t-card__foot">
            <div class="t-card__price"><small>from</small>{{ ugx($trip->fromPrice()) }}</div>
            <span class="arrow-dot"><x-icon name="arrow"/></span>
        </div>
    </div>
</a>
