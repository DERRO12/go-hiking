<x-layouts.admin :title="($item->exists ? 'Edit ' : 'New ').$r['singular']">
    <div class="page-title">
        <div>
            <a href="{{ route('admin.resource.index', $r['key']) }}" class="muted mono">← {{ $r['label'] }}</a>
            <h1 style="margin-top:6px">{{ $item->exists ? ($item->name ?? $item->title ?? $item->code ?? $item->question ?? 'Edit '.$r['singular']) : 'New '.$r['singular'] }}</h1>
        </div>
        @if ($item->exists)
            @php
                $routes = ['products' => 'product', 'trips' => 'trip', 'campsites' => 'campsite', 'posts' => 'blog.show', 'destinations' => 'destinations.show', 'pages' => 'page'];
                $publicRoute = $routes[$r['key']] ?? null;
            @endphp
            @if ($publicRoute && $item->slug)<a href="{{ route($publicRoute, $item->slug) }}" target="_blank" class="btn btn--ghost"><x-icon name="eye"/>View on site</a>@endif
        @endif
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.resource.update', [$r['key'], $item->id]) : route('admin.resource.store', $r['key']) }}" class="card">
        @csrf
        @if ($item->exists) @method('PUT') @endif
        <div class="form">
            @foreach ($r['fields'] as $name => $f)
                @php
                    $type = $f['type'];
                    $label = $f['label'] ?? ucfirst(str_replace('_', ' ', $name));
                    $val = old($name, $item->exists ? $item->{$name} : ($f['default'] ?? null));
                    $col = 'c'.($f['col'] ?? 12);
                @endphp
                @if ($type === 'section')
                    <div class="f-section">{{ $f['label'] }}</div>
                    @continue
                @endif
                <div class="f {{ $col }}">
                    @if ($type !== 'checkbox')<label for="f_{{ $name }}">{{ $label }}</label>@endif
                    @switch($type)
                        @case('textarea')
                            <textarea id="f_{{ $name }}" name="{{ $name }}" class="textarea" rows="{{ $f['rows'] ?? 4 }}">{{ $val }}</textarea>
                            @break
                        @case('html')
                            <div data-rte>
                                <div class="rte-bar">
                                    <button data-cmd="bold"><b>B</b></button><button data-cmd="italic"><i>I</i></button>
                                    <button data-cmd="formatBlock:H2">H2</button><button data-cmd="formatBlock:H3">H3</button><button data-cmd="formatBlock:P">¶</button>
                                    <button data-cmd="insertUnorderedList">• List</button><button data-cmd="insertOrderedList">1. List</button>
                                    <button data-cmd="formatBlock:BLOCKQUOTE">“ Quote</button><button data-cmd="createLink">Link</button><button data-cmd="insertImage">Image</button>
                                    <button data-cmd="removeFormat">Clear</button><button data-cmd="source" style="margin-left:auto">&lt;/&gt; HTML</button>
                                </div>
                                <div class="rte" contenteditable="true"></div>
                                <textarea name="{{ $name }}" class="textarea rte-src" hidden>{{ $val }}</textarea>
                            </div>
                            @break
                        @case('select')
                            <select id="f_{{ $name }}" name="{{ $name }}" class="select">
                                @unless (isset($f['default']))<option value="">—</option>@endunless
                                @foreach ($f['options'] as $k => $v)<option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $v }}</option>@endforeach
                            </select>
                            @break
                        @case('checkbox')
                            <label class="check"><input type="checkbox" name="{{ $name }}" value="1" @checked($val)> {{ $label }}</label>
                            @break
                        @case('money')
                        @case('number')
                            <input id="f_{{ $name }}" type="number" step="{{ $f['step'] ?? 1 }}" name="{{ $name }}" value="{{ $val }}" class="input">
                            @break
                        @case('date')
                            <input id="f_{{ $name }}" type="date" name="{{ $name }}" value="{{ $val ? \Illuminate\Support\Carbon::parse($val)->format('Y-m-d') : '' }}" class="input">
                            @break
                        @case('datetime')
                            <input id="f_{{ $name }}" type="datetime-local" name="{{ $name }}" value="{{ $val ? \Illuminate\Support\Carbon::parse($val)->format('Y-m-d\TH:i') : '' }}" class="input">
                            @break
                        @case('password')
                            <input id="f_{{ $name }}" type="password" name="{{ $name }}" class="input" autocomplete="new-password">
                            @break
                        @case('color')
                            <div class="color-field" data-color-field>
                                <input type="color" value="{{ $val ?: '#ffffff' }}" aria-label="Pick {{ strtolower($label) }}">
                                <input id="f_{{ $name }}" type="text" name="{{ $name }}" value="{{ $val }}" class="input" placeholder="Theme default" pattern="#[0-9a-fA-F]{6}" maxlength="7">
                                <button type="button" class="btn btn--ghost btn--sm" data-color-clear>Default</button>
                            </div>
                            @break
                        @case('url')
                            <input id="f_{{ $name }}" type="url" name="{{ $name }}" value="{{ $val }}" class="input" placeholder="{{ $f['placeholder'] ?? 'https://' }}">
                            @break
                        @case('image')
                            <div class="img-field">
                                @if ($item->{$name})<img src="{{ media($item->{$name}) }}" alt="">@endif
                                <div style="display:grid;gap:8px;flex:1">
                                    <input type="file" name="{{ $name }}" accept="image/*" class="input" style="padding-top:8px">
                                    <input type="text" name="{{ $name }}_url" class="input" placeholder="…or paste an image URL">
                                    @if ($item->{$name})<label class="check" style="height:auto"><input type="checkbox" name="{{ $name }}_remove" value="1"> Remove image</label>@endif
                                </div>
                            </div>
                            @break
                        @case('gallery')
                            @if ($item->{$name})
                                <div class="gal">
                                    @foreach ($item->{$name} as $g)
                                        <label title="Untick to remove"><img src="{{ media($g) }}" alt=""><input type="checkbox" name="{{ $name }}_keep[]" value="{{ $g }}" checked></label>
                                    @endforeach
                                </div>
                            @endif
                            <input type="file" name="{{ $name }}[]" multiple accept="image/*" class="input" style="padding-top:8px">
                            <textarea name="{{ $name }}_urls" class="textarea" rows="2" placeholder="…or paste image URLs, one per line" style="min-height:50px"></textarea>
                            @break
                        @case('specs')
                            <textarea id="f_{{ $name }}" name="{{ $name }}" class="textarea" rows="5" placeholder="Weight: 1.2 kg&#10;Sizes: S, M, L, XL">{{ is_array($val) ? collect($val)->map(fn ($v, $k) => "$k: $v")->implode("\n") : $val }}</textarea>
                            @break
                        @case('videos')
                            @if ($item->exists && $item->video_embeds)
                                <div class="gal">
                                    @foreach ($item->video_embeds as $v)
                                        <span class="pill" title="{{ $v['url'] }}">{{ $v['type'] === 'video' ? 'Uploaded clip' : parse_url($v['url'], PHP_URL_HOST) }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <textarea id="f_{{ $name }}" name="{{ $name }}" class="textarea" rows="3" placeholder="https://youtu.be/…&#10;https://www.tiktok.com/@club/video/…">{{ implode("\n", (array) $val) }}</textarea>
                            <input type="file" name="{{ $name }}_files[]" multiple accept="video/mp4,video/webm,video/quicktime" class="input" style="padding-top:8px">
                            @break
                        @case('options')
                            <div data-repeater>
                                <div data-rows>
                                    @foreach ((array) $val as $o)
                                        <div class="rep-row" style="grid-template-columns:160px 140px 1fr 36px">
                                            <input class="input" data-name="{{ $name }}[__i__][name]" value="{{ $o['name'] }}" placeholder="Option, e.g. Colour">
                                            <select class="select" data-name="{{ $name }}[__i__][type]"><option value="button" @selected(($o['type'] ?? '') !== 'color')>Buttons</option><option value="color" @selected(($o['type'] ?? '') === 'color')>Colour swatches</option></select>
                                            <input class="input" data-name="{{ $name }}[__i__][values]" value="{{ collect($o['values'])->map(fn ($v) => trim($v['label'].' '.($v['hex'] ?? '')))->implode(', ') }}" placeholder="Values, comma separated">
                                            <button class="btn btn--danger btn--sm" data-del style="height:42px">×</button>
                                        </div>
                                    @endforeach
                                </div>
                                <template><div class="rep-row" style="grid-template-columns:160px 140px 1fr 36px"><input class="input" data-name="{{ $name }}[__i__][name]" placeholder="Option, e.g. Size"><select class="select" data-name="{{ $name }}[__i__][type]"><option value="button">Buttons</option><option value="color">Colour swatches</option></select><input class="input" data-name="{{ $name }}[__i__][values]" placeholder="S, M, L, XL  or  Forest #2f5a3a, Sand #d8c7a3"><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div></template>
                                <div style="display:flex;gap:8px;flex-wrap:wrap">
                                    <button class="btn btn--ghost btn--sm" data-add><x-icon name="plus"/>Add option</button>
                                    <span class="muted" style="font-size:12px;align-self:center">Quick ideas: Size · Colour · Capacity (2P, 3P) · Shoe size (39–45) · Volume (25L, 40L) · Temperature rating</span>
                                </div>
                            </div>
                            @break
                        @case('variants')
                            @if ($item->exists && $item->variants->count())
                                <div class="table-wrap" style="margin-top:4px">
                                    <table class="variants-table">
                                        <thead><tr><th>Variant</th><th>Photo</th><th>SKU</th><th>Price</th><th>Was</th>@if ($item->is_rentable)<th>Hire/day</th>@endif<th>Availability</th><th>Stock</th><th>On</th></tr></thead>
                                        <tbody>
                                            @foreach ($item->variants as $v)
                                                <tr>
                                                    <td style="white-space:nowrap">
                                                        @foreach ($v->values as $on => $vv)
                                                            @php($hex = collect(collect($item->options)->firstWhere('name', $on)['values'] ?? [])->firstWhere('label', $vv)['hex'] ?? null)
                                                            <span class="pill" style="margin:1px">@if ($hex)<i class="sw" style="background:{{ $hex }}"></i>@endif{{ $vv }}</span>
                                                        @endforeach
                                                    </td>
                                                    <td style="min-width:150px">@if ($v->image)<img src="{{ $v->image_url }}" class="thumb" style="display:inline-block;vertical-align:middle;margin-right:6px">@endif<input type="file" name="variant_images[{{ $v->id }}]" accept="image/*" style="max-width:150px;font-size:12px"></td>
                                                    <td><input class="input" name="variants[{{ $v->id }}][sku]" value="{{ $v->sku }}" style="width:110px"></td>
                                                    <td><input class="input" type="number" name="variants[{{ $v->id }}][price]" value="{{ $v->price }}" placeholder="{{ $item->price }}" style="width:110px"></td>
                                                    <td><input class="input" type="number" name="variants[{{ $v->id }}][compare_price]" value="{{ $v->compare_price }}" style="width:100px"></td>
                                                    @if ($item->is_rentable)<td><input class="input" type="number" name="variants[{{ $v->id }}][rent_price_per_day]" value="{{ $v->rent_price_per_day }}" placeholder="{{ $item->rent_price_per_day }}" style="width:95px"></td>@endif
                                                    <td><select class="select" name="variants[{{ $v->id }}][availability]" style="width:130px"><option value="">Same as product</option>@foreach (['preorder' => 'Pre-order', 'in_stock' => 'In stock', 'out_of_stock' => 'Sold out'] as $k => $l)<option value="{{ $k }}" @selected($v->availability === $k)>{{ $l }}</option>@endforeach</select></td>
                                                    <td><input class="input" type="number" name="variants[{{ $v->id }}][stock]" value="{{ $v->stock }}" style="width:70px"></td>
                                                    <td><input type="checkbox" name="variants[{{ $v->id }}][is_active]" value="1" @checked($v->is_active) style="width:18px;height:18px;accent-color:var(--fern)"></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <small>Leave price empty to use the product price. Untick "On" to hide a combination you don't sell.</small>
                            @else
                                <p class="muted" style="margin:0;font-size:13px">Variants appear here after you add options and save.</p>
                            @endif
                            @break
                        @case('packages')
                            <input type="hidden" name="{{ $name }}_present" value="1">
                            <div data-repeater>
                                <div data-rows class="pkg-rows">
                                    @foreach ($item->exists ? $item->packages : [] as $p)
                                        <div class="rep-row pkg-row">
                                            <input type="hidden" data-name="{{ $name }}[__i__][id]" value="{{ $p->id }}">
                                            <input class="input" data-name="{{ $name }}[__i__][name]" value="{{ $p->name }}" placeholder="Package name, e.g. Lodge comfort">
                                            <input class="input" data-name="{{ $name }}[__i__][tagline]" value="{{ $p->tagline }}" placeholder="Short line, e.g. Hot showers & proper beds">
                                            <input class="input" data-name="{{ $name }}[__i__][accommodation]" value="{{ $p->accommodation }}" placeholder="Accommodation">
                                            <input class="input" type="number" data-name="{{ $name }}[__i__][price]" value="{{ $p->price }}" placeholder="Price EAC">
                                            <input class="input" type="number" data-name="{{ $name }}[__i__][price_fr]" value="{{ $p->price_fr }}" placeholder="Foreign resident">
                                            <input class="input" type="number" data-name="{{ $name }}[__i__][price_fnr]" value="{{ $p->price_fnr }}" placeholder="Foreign non-resident">
                                            <input class="input" type="number" data-name="{{ $name }}[__i__][seats_per_departure]" value="{{ $p->seats_per_departure }}" placeholder="Seat limit per date">
                                            <textarea class="textarea pkg-inc" data-name="{{ $name }}[__i__][inclusions]" rows="3" placeholder="What's included, one per line">{{ $p->inclusions }}</textarea>
                                            <label class="check"><input type="checkbox" data-name="{{ $name }}[__i__][is_popular]" value="1" @checked($p->is_popular)> Most popular</label>
                                            <label class="check"><input type="checkbox" data-name="{{ $name }}[__i__][is_active]" value="1" @checked($p->is_active)> On sale</label>
                                            <button class="btn btn--danger btn--sm" data-del>Remove</button>
                                        </div>
                                    @endforeach
                                </div>
                                <template><div class="rep-row pkg-row"><input class="input" data-name="{{ $name }}[__i__][name]" placeholder="Package name, e.g. Budget camping"><input class="input" data-name="{{ $name }}[__i__][tagline]" placeholder="Short line"><input class="input" data-name="{{ $name }}[__i__][accommodation]" placeholder="Accommodation"><input class="input" type="number" data-name="{{ $name }}[__i__][price]" placeholder="Price EAC"><input class="input" type="number" data-name="{{ $name }}[__i__][price_fr]" placeholder="Foreign resident"><input class="input" type="number" data-name="{{ $name }}[__i__][price_fnr]" placeholder="Foreign non-resident"><input class="input" type="number" data-name="{{ $name }}[__i__][seats_per_departure]" placeholder="Seat limit per date"><textarea class="textarea pkg-inc" data-name="{{ $name }}[__i__][inclusions]" rows="3" placeholder="What's included, one per line"></textarea><label class="check"><input type="checkbox" data-name="{{ $name }}[__i__][is_popular]" value="1"> Most popular</label><label class="check"><input type="checkbox" data-name="{{ $name }}[__i__][is_active]" value="1" checked> On sale</label><button class="btn btn--danger btn--sm" data-del>Remove</button></div></template>
                                <button class="btn btn--ghost btn--sm" data-add><x-icon name="plus"/>Add package</button>
                            </div>
                            @break
                        @case('departures')
                            <input type="hidden" name="{{ $name }}_present" value="1">
                            <div data-repeater>
                                <div class="rep-row rep-head" style="grid-template-columns:1.2fr 1.2fr .7fr 1fr 1fr .9fr 36px"><small>Start</small><small>End</small><small>Seats</small><small>Price (EAC)</small><small>Status</small><small>Booked</small><span></span></div>
                                <div data-rows>
                                    @foreach ($item->exists ? $item->departures : [] as $d)
                                        <div class="rep-row" style="grid-template-columns:1.2fr 1.2fr .7fr 1fr 1fr .9fr 36px">
                                            <input type="hidden" data-name="{{ $name }}[__i__][id]" value="{{ $d->id }}">
                                            <input type="date" class="input" data-name="{{ $name }}[__i__][start_date]" value="{{ $d->start_date->format('Y-m-d') }}">
                                            <input type="date" class="input" data-name="{{ $name }}[__i__][end_date]" value="{{ $d->end_date?->format('Y-m-d') }}">
                                            <input type="number" class="input" data-name="{{ $name }}[__i__][capacity]" value="{{ $d->capacity }}" placeholder="{{ $item->capacity }}">
                                            <input type="number" class="input" data-name="{{ $name }}[__i__][price]" value="{{ $d->price }}" placeholder="{{ $item->price }}">
                                            <select class="select" data-name="{{ $name }}[__i__][status]">@foreach (['open' => 'Open', 'closed' => 'Closed', 'cancelled' => 'Cancelled'] as $k => $v)<option value="{{ $k }}" @selected($d->status === $k)>{{ $v }}</option>@endforeach</select>
                                            <span class="mono" style="padding-top:12px">{{ $d->bookedSeats() }}/{{ $d->capacityValue() }}</span>
                                            <button class="btn btn--danger btn--sm" data-del style="height:42px">×</button>
                                        </div>
                                    @endforeach
                                </div>
                                <template><div class="rep-row" style="grid-template-columns:1.2fr 1.2fr .7fr 1fr 1fr .9fr 36px"><input type="date" class="input" data-name="{{ $name }}[__i__][start_date]"><input type="date" class="input" data-name="{{ $name }}[__i__][end_date]"><input type="number" class="input" data-name="{{ $name }}[__i__][capacity]" placeholder="default"><input type="number" class="input" data-name="{{ $name }}[__i__][price]" placeholder="default"><select class="select" data-name="{{ $name }}[__i__][status]"><option value="open">Open</option><option value="closed">Closed</option><option value="cancelled">Cancelled</option></select><span class="mono" style="padding-top:12px">new</span><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div></template>
                                <button class="btn btn--ghost btn--sm" data-add><x-icon name="plus"/>Add departure date</button>
                            </div>
                            @break
                        @case('faqs')
                            <div data-itinerary>
                                <div data-rows>
                                    @foreach ((array) $val as $q)
                                        <div class="itin-row"><span>Q</span><input class="input" data-name="{{ $name }}[__i__][question]" value="{{ $q['question'] ?? '' }}" placeholder="Question"><textarea class="textarea" data-name="{{ $name }}[__i__][answer]" rows="2" style="min-height:42px" placeholder="Answer">{{ $q['answer'] ?? '' }}</textarea><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div>
                                    @endforeach
                                </div>
                                <template><div class="itin-row"><span>Q</span><input class="input" data-name="{{ $name }}[__i__][question]" placeholder="Question"><textarea class="textarea" data-name="{{ $name }}[__i__][answer]" rows="2" style="min-height:42px" placeholder="Answer"></textarea><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div></template>
                                <button class="btn btn--ghost btn--sm" data-add data-label="Q"><x-icon name="plus"/>Add question</button>
                            </div>
                            @break
                        @case('itinerary')
                            <div data-itinerary>
                                <div data-rows>
                                    @foreach ((array) $val as $i => $d)
                                        <div class="itin-row"><span>Day {{ $i + 1 }}</span><input class="input" data-name="{{ $name }}[__i__][title]" value="{{ $d['title'] ?? '' }}" placeholder="Title"><textarea class="textarea" data-name="{{ $name }}[__i__][details]" rows="2" style="min-height:42px" placeholder="What happens">{{ $d['details'] ?? '' }}</textarea><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div>
                                    @endforeach
                                </div>
                                <template><div class="itin-row"><span>Day</span><input class="input" data-name="{{ $name }}[__i__][title]" placeholder="Title"><textarea class="textarea" data-name="{{ $name }}[__i__][details]" rows="2" style="min-height:42px" placeholder="What happens"></textarea><button class="btn btn--danger btn--sm" data-del style="height:42px">×</button></div></template>
                                <button class="btn btn--ghost btn--sm" data-add><x-icon name="plus"/>Add day</button>
                            </div>
                            @break
                        @default
                            <input id="f_{{ $name }}" type="text" name="{{ $name }}" value="{{ $val }}" class="input">
                    @endswitch
                    @if (! empty($f['help']))<small>{{ $f['help'] }}</small>@endif
                    @error($name)<span class="err">{{ $message }}</span>@enderror
                </div>
            @endforeach
            @unless ($r['readonly'] ?? false)
                <div class="sticky-actions"><button class="btn btn--ember">{{ $item->exists ? 'Save changes' : 'Create '.$r['singular'] }}</button><a href="{{ route('admin.resource.index', $r['key']) }}" class="btn btn--ghost">Cancel</a></div>
            @endunless
        </div>
    </form>
</x-layouts.admin>
