<x-layouts.admin title="Page content">
    @php
        $previewUrls = ['home' => route('home'), 'page_shop' => route('shop'), 'page_hire' => route('rentals'), 'page_trips' => route('trips'), 'page_campsites' => route('campsites'), 'page_destinations' => route('destinations'), 'page_journal' => route('blog'), 'page_clubs' => route('partners'), 'page_about' => route('about'), 'page_contact' => route('contact'), 'page_faq' => route('faq'), 'page_gallery' => route('gallery'), 'footer' => route('home')];
        $preview = $previewUrls[$current] ?? (str_starts_with($current, 'home_') ? route('home') : route('home'));
    @endphp
    <div class="page-title">
        <div><h1>Page content</h1><p>Edit every heading, paragraph, button and hero on the site. Wrap words in [brackets] to show them in the italic accent.</p></div>
        <a href="{{ $preview }}" target="_blank" class="btn btn--ghost"><x-icon name="eye"/>Preview page</a>
    </div>

    <div class="content-layout">
        <nav class="content-nav card">
            @foreach ($sections as $page => $items)
                <h6>{{ $page }}</h6>
                @foreach ($items as $key => $s)
                    <a href="{{ route('admin.content', ['s' => $key]) }}" @class(['on' => $key === $current])>{{ $s['label'] }}</a>
                @endforeach
            @endforeach
        </nav>

        <div>
            <form method="POST" action="{{ route('admin.content.save') }}" enctype="multipart/form-data" class="card">
                @csrf
                <input type="hidden" name="s" value="{{ $current }}">
                <h3 style="font-size:22px">{{ $section['page'] }} · {{ $section['label'] }}</h3>
                <div class="form">
                    @foreach ($section['fields'] as $field => $def)
                        @php
                            [$type, $label] = $def;
                            $val = content($current.'.'.$field);
                            $wide = in_array($type, ['textarea', 'items', 'list', 'image', 'video']);
                        @endphp
                        <div class="f {{ $wide ? '' : 'c6' }}">
                            @if ($type === 'checkbox')
                                <label class="check"><input type="checkbox" name="{{ $field }}" value="1" @checked($val)> {{ $label }}</label>
                            @else
                                <label for="c_{{ $field }}">{{ $label }}</label>
                                @switch($type)
                                    @case('textarea')
                                        <textarea id="c_{{ $field }}" name="{{ $field }}" class="textarea" rows="3">{{ $val }}</textarea>
                                        @break
                                    @case('list')
                                        <textarea id="c_{{ $field }}" name="{{ $field }}" class="textarea" rows="{{ max(3, count($val) + 1) }}">{{ implode("\n", $val) }}</textarea>
                                        <small>One per line.</small>
                                        @break
                                    @case('select')
                                        <select id="c_{{ $field }}" name="{{ $field }}" class="select">@foreach ($def[3] as $k => $v)<option value="{{ $k }}" @selected($val === $k)>{{ $v }}</option>@endforeach</select>
                                        @break
                                    @case('image')
                                    @case('video')
                                        <div class="img-field">
                                            @if ($val)
                                                @if ($type === 'image')<img src="{{ media($val) }}" alt="">@else<video src="{{ media($val) }}" muted style="width:160px;border-radius:10px"></video>@endif
                                            @endif
                                            <div style="display:grid;gap:8px;flex:1">
                                                <input type="file" name="{{ $field }}" accept="{{ $type === 'image' ? 'image/*' : 'video/mp4,video/webm' }}" class="input" style="padding-top:8px">
                                                <input type="text" name="{{ $field }}_url" class="input" placeholder="…or paste a {{ $type }} URL">
                                                @if ($val)<label class="check" style="height:auto;font-weight:500;font-size:13px"><input type="checkbox" name="{{ $field }}_remove" value="1"> Remove</label>@endif
                                            </div>
                                        </div>
                                        @break
                                    @case('items')
                                        <div data-repeater>
                                            <div data-rows>
                                                @foreach ($val as $row)
                                                    <div class="rep-row" style="grid-template-columns:repeat({{ count($def['sub']) }}, 1fr) 36px">
                                                        @foreach ($def['sub'] as $sk => $sl)<input class="input" data-name="{{ $field }}[__i__][{{ $sk }}]" value="{{ $row[$sk] ?? '' }}" placeholder="{{ $sl }}">@endforeach
                                                        <button class="btn btn--danger btn--sm" data-del style="height:42px">×</button>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <template><div class="rep-row" style="grid-template-columns:repeat({{ count($def['sub']) }}, 1fr) 36px">@foreach ($def['sub'] as $sk => $sl)<input class="input" data-name="{{ $field }}[__i__][{{ $sk }}]" placeholder="{{ $sl }}">@endforeach<button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div></template>
                                            <button class="btn btn--ghost btn--sm" data-add><x-icon name="plus"/>Add</button>
                                        </div>
                                        @break
                                    @default
                                        <input id="c_{{ $field }}" name="{{ $field }}" value="{{ $val }}" class="input">
                                @endswitch
                            @endif
                        </div>
                    @endforeach
                    <div class="sticky-actions"><button class="btn btn--ember">Save {{ strtolower($section['label']) }}</button></div>
                </div>
            </form>
            <form method="POST" action="{{ route('admin.content.reset') }}" data-confirm="Restore the original text for this section? Your edits here will be lost." style="margin-top:12px">
                @csrf <input type="hidden" name="s" value="{{ $current }}">
                <button class="btn btn--ghost btn--sm">Restore original text</button>
            </form>
        </div>
    </div>
</x-layouts.admin>
