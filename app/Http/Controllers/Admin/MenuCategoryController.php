<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuCategoryRequest;
use App\Models\MenuCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuCategoryController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', MenuCategory::class);

        $categories = MenuCategory::query()
            ->withCount([
                'menuItems',
                'menuItems as archived_items_count' => fn ($query) => $query->onlyTrashed(),
            ])
            ->ordered()
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $this->authorize('create', MenuCategory::class);

        $category = new MenuCategory(['is_active' => true, 'sort_order' => 0]);

        return view('admin.categories.create', compact('category'));
    }

    public function store(MenuCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $base = filled($data['slug'] ?? null) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['slug'] = $this->uniqueSlug($base);

        MenuCategory::query()->create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori menu berhasil ditambahkan.');
    }

    public function edit(MenuCategory $category): View
    {
        $this->authorize('update', $category);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(MenuCategoryRequest $request, MenuCategory $category): RedirectResponse
    {
        $data = $request->validated();

        if (filled($data['slug'] ?? null)) {
            $data['slug'] = $this->uniqueSlug(Str::slug($data['slug']), $category->id);
        } else {
            unset($data['slug']);
        }

        $category->update($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil diperbarui.");
    }

    public function destroy(MenuCategory $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        $totalItems = $category->menuItems()->withTrashed()->count();

        if ($totalItems > 0) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', "Kategori \"{$category->name}\" tidak dapat dihapus karena masih memiliki {$totalItems} menu (termasuk arsip). Nonaktifkan kategori atau pindahkan menu terlebih dahulu.");
        }

        $name = $category->name;
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $base = $base !== '' ? $base : 'kategori';
        $slug = $base;
        $suffix = 2;

        while (MenuCategory::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
