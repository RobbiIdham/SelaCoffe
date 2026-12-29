<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GalleryRequest;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Gallery::class);

        $galleries = Gallery::query()->with('media')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.galleries.index', compact('galleries'));
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        $this->authorize('create', Gallery::class);

        Gallery::query()->create($request->validated());

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        $this->authorize('update', $gallery);

        return view('admin.galleries.edit', [
            'gallery' => $gallery->load('media'),
        ]);
    }

    public function update(GalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        $this->authorize('update', $gallery);

        $gallery->update($request->validated());

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->authorize('delete', $gallery);

        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
