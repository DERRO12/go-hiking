@props(['product', 'mode' => 'buy'])
@php
    $variants = $product->variants->where('is_active', true)->values()->map->toFrontend();
@endphp
<div class="variant-picker" data-variants='@json($variants)' data-mode="{{ $mode }}" data-wa-base="{{ wa_link('__MSG__') }}" data-name="{{ $product->name }}" data-url="{{ route('product', $product) }}">
    @foreach ($product->options as $opt)
        <div class="opt">
            <div class="opt__label">{{ $opt['name'] }}: <b data-opt-current="{{ $opt['name'] }}"></b>
                @if ($loop->last && $product->size_guide && stripos($opt['name'], 'size') !== false)
                    <a href="{{ media($product->size_guide) }}" target="_blank" rel="noopener" class="opt__guide">Size guide</a>
                @endif
            </div>
            <div class="opt__values" role="radiogroup" aria-label="{{ $opt['name'] }}">
                @foreach ($opt['values'] as $v)
                    @if (($opt['type'] ?? '') === 'color')
                        <button type="button" class="swatch" data-opt="{{ $opt['name'] }}" data-val="{{ $v['label'] }}" title="{{ $v['label'] }}" aria-label="{{ $v['label'] }}" style="--c:{{ $v['hex'] ?? '#888' }}"><i></i></button>
                    @else
                        <button type="button" class="opt-btn" data-opt="{{ $opt['name'] }}" data-val="{{ $v['label'] }}">{{ $v['label'] }}</button>
                    @endif
                @endforeach
            </div>
        </div>
    @endforeach
    <input type="hidden" name="variant" value="">
    @error('variant')<span class="error-text">{{ $message }}</span>@enderror
</div>
