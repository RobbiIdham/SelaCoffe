<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StockStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\MenuItemRequest;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', MenuItem::class);

        $tab = $request->query('tab') === 'archive' ? 'archive' : 'active';
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'category' => (string) $request->query('category', ''),
            'status' => (string) $request->query('status', ''),
        ];

        $query = MenuItem::query()
            ->with(['category', 'media'])
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($tab === 'archive') {
            $query->onlyTrashed();
        }

        if ($filters['search'] !== '') {
            $term = '%'.mb_strtolower($filters['search']).'%';
            $query->whereRaw('LOWER(name) LIKE ?', [$term]);
        }

        if ($filters['category'] !== '') {
            $query->where('category_id', $filters['category']);
        }

        if ($filters['status'] !== '' && StockStatus::tryFrom($filters['status'])) {
            $query->where('stock_status', $filters['status']);
        }

        $items = $query->paginate(10)->withQueryString();

        $categories = MenuCategory::query()->ordered()->get();
        $activeCount = MenuItem::query()->count();
        $archivedCount = MenuItem::query()->onlyTrashed()->count();

        return view('admin.menu.index', compact('items', 'categories', 'tab', 'filters', 'activeCount', 'archivedCount'));
    }

    public function create(): View
    {
        $this->authorize('create', MenuItem::class);

        $categories = MenuCategory::query()->ordered()->get();
        $tags = config('sela.menu_tags');
        $menuItem = new MenuItem(['stock_status' => StockStatus::Available, 'tags' => []]);

        return view('admin.menu.create', compact('categories', 'tags', 'menuItem'));
    }

    public function store(MenuItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug(Str::slug($data['name']));
        $data['media_id'] = $data['media_id'] ?? null;

        MenuItem::query()->create($data);

        return redirect()
            ->route('admin.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(MenuItem $menuItem): View
    {
        $this->authorize('update', $menuItem);

        $categories = MenuCategory::query()->ordered()->get();
        $tags = array_values(array_unique(array_merge(config('sela.menu_tags'), $menuItem->tags ?? [])));

        return view('admin.menu.edit', compact('menuItem', 'categories', 'tags'));
    }

    public function update(MenuItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $data = $request->validated();
        $data['media_id'] = $data['media_id'] ?? null;

        $menuItem->update($data);

        return redirect()
            ->route('admin.menu.index')
            ->with('success', "Menu \"{$menuItem->name}\" berhasil diperbarui.");
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $this->authorize('delete', $menuItem);

        $name = $menuItem->name;
        $menuItem->delete();

        return redirect()
            ->route('admin.menu.index')
            ->with('success', "Menu \"{$name}\" dipindahkan ke arsip. Menu musiman tetap dapat dipulihkan kapan saja.");
    }

    public function restore(MenuItem $menuItem): RedirectResponse
    {
        $this->authorize('restore', $menuItem);

        $menuItem->restore();

        return redirect()
            ->route('admin.menu.index', ['tab' => 'archive'])
            ->with('success', "Menu \"{$menuItem->name}\" berhasil dipulihkan dari arsip.");
    }

    public function forceDelete(MenuItem $menuItem): RedirectResponse
    {
        $this->authorize('forceDelete', $menuItem);

        $name = $menuItem->name;
        $menuItem->forceDelete();

        return redirect()
            ->route('admin.menu.index', ['tab' => 'archive'])
            ->with('success', "Menu \"{$name}\" dihapus permanen.");
    }

    public function toggleStock(Request $request, MenuItem $menuItem): RedirectResponse|JsonResponse
    {
        $this->authorize('updateStock', $menuItem);

        $validated = $request->validate([
            'stock_status' => ['required', Rule::enum(StockStatus::class)],
        ], [
            'stock_status.required' => 'Status stok wajib dipilih.',
            'stock_status.enum' => 'Status stok tidak valid.',
        ]);

        $menuItem->update(['stock_status' => $validated['stock_status']]);

        $message = "Status stok \"{$menuItem->name}\" diperbarui menjadi {$menuItem->stock_status->label()}.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'stock_status' => $menuItem->stock_status->value,
                'label' => $menuItem->stock_status->label(),
            ]);
        }

        return back()->with('success', $message);
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $base = $base !== '' ? $base : 'menu';
        $slug = $base;
        $suffix = 2;

        while (MenuItem::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
