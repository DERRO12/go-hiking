<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Resources;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    public function index(Request $request, string $resource)
    {
        $r = Resources::get($resource);
        $q = $r['model']::query();

        foreach (array_keys($r['columns']) as $col) {
            if (str_contains($col, '.')) {
                $q->with(Str::before($col, '.'));
            }
        }
        if (($s = $request->get('q')) && ! empty($r['search'])) {
            $q->where(function ($w) use ($r, $s) {
                foreach ($r['search'] as $f) {
                    $w->orWhere($f, 'like', "%$s%");
                }
            });
        }
        foreach ($r['filters'] ?? [] as $f => $opts) {
            if ($v = $request->get($f)) {
                $q->where($f, $v);
            }
        }
        [$col, $dir] = $r['order'] ?? ['id', 'desc'];
        $q->orderBy($col, $dir);

        return view('admin.resource.index', [
            'r' => $r,
            'items' => $q->paginate(20)->withQueryString(),
        ]);
    }

    public function create(string $resource)
    {
        $r = Resources::get($resource);
        abort_if($r['readonly'] ?? false, 403);

        return view('admin.resource.form', ['r' => $r, 'item' => new $r['model']]);
    }

    public function store(Request $request, string $resource)
    {
        $r = Resources::get($resource);
        abort_if($r['readonly'] ?? false, 403);
        $item = new $r['model'];
        $this->fill($request, $r, $item);
        $item->save();
        $this->afterSave($request, $r, $item);

        return redirect()->route('admin.resource.index', $resource)->with('success', ucfirst($r['singular']).' created.');
    }

    public function edit(string $resource, int $id)
    {
        $r = Resources::get($resource);
        $item = $r['model']::findOrFail($id);
        if ($resource === 'contact_messages' && ! $item->is_read) {
            $item->update(['is_read' => true]);
        }

        return view('admin.resource.form', compact('r', 'item'));
    }

    public function update(Request $request, string $resource, int $id)
    {
        $r = Resources::get($resource);
        $item = $r['model']::findOrFail($id);
        $this->fill($request, $r, $item);
        $item->save();
        $this->afterSave($request, $r, $item);

        return redirect()->route('admin.resource.edit', [$resource, $id])->with('success', 'Saved.');
    }

    public function destroy(Request $request, string $resource, int $id)
    {
        $r = Resources::get($resource);
        $item = $r['model']::findOrFail($id);
        if ($resource === 'users' && $item->id === $request->user()->id) {
            return back()->withErrors(['delete' => 'You cannot delete your own account.']);
        }
        $item->delete();

        return redirect()->route('admin.resource.index', $resource)->with('success', ucfirst($r['singular']).' deleted.');
    }

    /** Child rows that need the parent id (trip departures). */
    private function afterSave(Request $request, array $r, Model $item): void
    {
        if ($item instanceof \App\Models\Product && array_key_exists('options', $r['fields'])) {
            // apply edits to existing variant rows first, then regenerate combinations from options
            foreach ((array) $request->input('variants', []) as $id => $row) {
                $v = $item->variants()->find($id);
                if (! $v) {
                    continue;
                }
                $num = fn ($k) => ($row[$k] ?? '') === '' ? null : (int) str_replace(',', '', $row[$k]);
                $data = [
                    'sku' => $row['sku'] ?? null,
                    'price' => $num('price'),
                    'compare_price' => $num('compare_price'),
                    'rent_price_per_day' => $num('rent_price_per_day'),
                    'stock' => (int) ($row['stock'] ?? 0),
                    'availability' => in_array($row['availability'] ?? '', ['preorder', 'in_stock', 'out_of_stock']) ? $row['availability'] : null,
                    'is_active' => ! empty($row['is_active']),
                ];
                if ($request->hasFile("variant_images.$id")) {
                    $request->validate(["variant_images.$id" => 'image|max:20480']);
                    $data['image'] = $request->file("variant_images.$id")->store('uploads/variants', 'public');
                } elseif (! empty($row['image_remove'])) {
                    $data['image'] = null;
                }
                $v->update($data);
            }
            $item->syncVariantsFromOptions();
        }

        if ($item instanceof \App\Models\Trip && $request->has('packages_present')) {
            $keep = [];
            foreach (array_values((array) $request->input('packages', [])) as $i => $row) {
                if (trim($row['name'] ?? '') === '' || ($row['price'] ?? '') === '') {
                    continue;
                }
                $n = fn ($k) => ($row[$k] ?? '') === '' ? null : (int) str_replace(',', '', $row[$k]);
                $values = [
                    'name' => trim($row['name']), 'tagline' => $row['tagline'] ?? null, 'accommodation' => $row['accommodation'] ?? null,
                    'inclusions' => $row['inclusions'] ?? null, 'price' => $n('price'), 'price_fr' => $n('price_fr'), 'price_fnr' => $n('price_fnr'),
                    'seats_per_departure' => $n('seats_per_departure'), 'is_popular' => ! empty($row['is_popular']), 'is_active' => ! empty($row['is_active']), 'sort' => $i,
                ];
                $pkg = ! empty($row['id']) ? $item->packages()->find($row['id']) : null;
                $pkg ? $pkg->update($values) : ($pkg = $item->packages()->create($values));
                $keep[] = $pkg->id;
            }
            $item->packages()->whereNotIn('id', $keep)->get()->each(function ($p) {
                \App\Models\OrderItem::where('package_id', $p->id)->exists() ? $p->update(['is_active' => false]) : $p->delete();
            });
        }

        foreach ($r['fields'] as $name => $f) {
            if ($f['type'] !== 'departures' || ! $request->has($name.'_present')) {
                continue;
            }
            $keep = [];
            foreach ((array) $request->input($name, []) as $row) {
                if (empty($row['start_date'])) {
                    continue;
                }
                $values = [
                    'start_date' => $row['start_date'],
                    'end_date' => ($row['end_date'] ?? null) ?: null,
                    'capacity' => ($row['capacity'] ?? '') === '' ? null : (int) $row['capacity'],
                    'price' => ($row['price'] ?? '') === '' ? null : (int) $row['price'],
                    'status' => in_array($row['status'] ?? 'open', ['open', 'closed', 'cancelled']) ? $row['status'] : 'open',
                    'note' => $row['note'] ?? null,
                ];
                $dep = ! empty($row['id']) ? $item->departures()->find($row['id']) : null;
                $dep ? $dep->update($values) : ($dep = $item->departures()->create($values));
                $keep[] = $dep->id;
            }
            // never hard-delete a departure that has bookings; cancel it instead
            $item->departures()->whereNotIn('id', $keep)->get()->each(function ($d) {
                \App\Models\OrderItem::where('departure_id', $d->id)->exists() ? $d->update(['status' => 'cancelled']) : $d->delete();
            });
            // keep the trip's headline dates in sync with the next departure
            $next = $item->departures()->where('start_date', '>=', today())->where('status', 'open')->orderBy('start_date')->first();
            if ($next) {
                $item->forceFill(['start_date' => $next->start_date, 'end_date' => $next->end_date])->saveQuietly();
            }
        }
    }

    private function fill(Request $request, array $r, Model $item): void
    {
        $rules = [];
        foreach ($r['fields'] as $name => $f) {
            if (($f['type'] ?? '') === 'section') {
                continue;
            }
            $rule = $f['rules'] ?? 'nullable';
            if ($f['type'] === 'image') {
                $rules[$name] = 'nullable|image|max:20480';
                $rules[$name.'_url'] = 'nullable|string|max:500';
                continue;
            }
            if ($f['type'] === 'gallery') {
                $rules[$name.'.*'] = 'nullable|image|max:20480';
                continue;
            }
            if ($f['type'] === 'videos') {
                $rules[$name.'_files.*'] = 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:51200';
                continue;
            }
            if (in_array($f['type'], ['faqs', 'departures', 'options', 'variants', 'packages'])) {
                continue;
            }
            $rules[$name] = $rule;
        }
        if (isset($r['fields']['slug'])) {
            $rules['slug'] = 'nullable|alpha_dash|max:180';
        }
        if ($item instanceof \App\Models\User) {
            $rules['email'] = 'required|email|unique:users,email,'.($item->id ?? 'NULL');
            $rules['password'] = ($item->exists ? 'nullable' : 'required').'|min:8';
        }
        $request->validate($rules);

        foreach ($r['fields'] as $name => $f) {
            $type = $f['type'];
            switch ($type) {
                case 'section':
                case 'departures':
                case 'variants':
                case 'packages':
                    break;
                case 'checkbox':
                    $item->{$name} = $request->boolean($name);
                    break;
                case 'image':
                    if ($request->hasFile($name)) {
                        $item->{$name} = $request->file($name)->store('uploads/'.$r['key'], 'public');
                    } elseif ($request->boolean($name.'_remove')) {
                        $item->{$name} = null;
                    } elseif ($request->filled($name.'_url')) {
                        $item->{$name} = $request->input($name.'_url');
                    }
                    break;
                case 'gallery':
                    $keep = array_values(array_filter((array) $request->input($name.'_keep', [])));
                    foreach ((array) $request->file($name, []) as $file) {
                        $keep[] = $file->store('uploads/'.$r['key'], 'public');
                    }
                    foreach (preg_split('/\s+/', (string) $request->input($name.'_urls')) as $u) {
                        if (Str::startsWith($u, 'http')) {
                            $keep[] = $u;
                        }
                    }
                    $item->{$name} = $keep;
                    break;
                case 'videos':
                    $list = collect(preg_split('/\s+/', (string) $request->input($name)))->map(fn ($u) => trim($u))->filter()->values()->all();
                    foreach ((array) $request->file($name.'_files', []) as $file) {
                        $list[] = $file->store('uploads/videos', 'public');
                    }
                    $item->{$name} = $list;
                    break;
                case 'options':
                    $item->{$name} = collect($request->input($name, []))
                        ->filter(fn ($o) => trim($o['name'] ?? '') !== '' && trim($o['values'] ?? '') !== '')
                        ->map(function ($o) {
                            $type = ($o['type'] ?? 'button') === 'color' ? 'color' : 'button';
                            $values = collect(explode(',', $o['values']))->map(fn ($v) => trim($v))->filter()->map(function ($v) use ($type) {
                                if ($type === 'color' && preg_match('/^(.*?)\s*(#[0-9a-f]{3,8})$/i', $v, $m)) {
                                    return ['label' => trim($m[1]) ?: $m[2], 'hex' => $m[2]];
                                }

                                return ['label' => $v];
                            })->unique('label')->values()->all();

                            return ['name' => trim($o['name']), 'type' => $type, 'values' => $values];
                        })->values()->all();
                    break;
                case 'faqs':
                    $item->{$name} = collect($request->input($name, []))
                        ->filter(fn ($q) => trim($q['question'] ?? '') !== '')
                        ->map(fn ($q) => ['question' => trim($q['question']), 'answer' => trim($q['answer'] ?? '')])->values()->all();
                    break;
                case 'itinerary':
                    $days = collect($request->input($name, []))
                        ->filter(fn ($d) => trim($d['title'] ?? '') !== '' || trim($d['details'] ?? '') !== '')
                        ->values()->map(fn ($d, $i) => ['day' => $i + 1, 'title' => $d['title'] ?? '', 'details' => $d['details'] ?? ''])->all();
                    $item->{$name} = $days;
                    break;
                case 'specs':
                    $item->{$name} = collect(preg_split('/\r\n|\n/', (string) $request->input($name)))
                        ->map(fn ($l) => trim($l))->filter()->mapWithKeys(function ($l) {
                            [$k, $v] = array_pad(explode(':', $l, 2), 2, '');

                            return [trim($k) => trim($v)];
                        })->all();
                    break;
                case 'password':
                    if ($request->filled($name)) {
                        $item->{$name} = $request->input($name);
                    }
                    break;
                case 'money':
                case 'number':
                    $v = $request->input($name);
                    $item->{$name} = ($v === null || $v === '') ? ($f['default'] ?? null) : (str_contains((string) ($f['step'] ?? ''), '.') ? (float) $v : (int) str_replace(',', '', $v));
                    break;
                default:
                    $v = $request->input($name);
                    if (! empty($f['upper']) && $v) {
                        $v = strtoupper(trim($v));
                    }
                    $item->{$name} = ($v === '' || $v === null) ? ($f['type'] === 'select' && isset($f['default']) ? $f['default'] : null) : $v;
            }
        }

        if (array_key_exists('slug', $r['fields'])) {
            $source = $item->name ?? $item->title ?? Str::random(6);
            $slug = Str::slug($item->slug ?: $source);
            $base = $slug;
            $i = 2;
            while ($item->newQuery()->where('slug', $slug)->when($item->exists, fn ($q) => $q->where('id', '!=', $item->id))->exists()) {
                $slug = $base.'-'.$i++;
            }
            $item->slug = $slug;
        }
    }
}
