<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Models\MediaAsset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MediaAssetController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', MediaAsset::class);

        $assets = MediaAsset::query()
            ->with('uploader')
            ->withCount([
                'menuItems as menu_items_count' => fn ($query) => $query->withTrashed(),
                'promotions',
                'galleries',
            ])
            ->orderByDesc('id')
            ->paginate(12);

        return view('admin.media.index', compact('assets'));
    }

    public function store(StoreMediaRequest $request): RedirectResponse
    {
        $this->authorize('create', MediaAsset::class);

        $file = $request->file('file');

        if ($file === null) {
            return back()->withInput()->with('error', 'File gambar tidak ditemukan.');
        }

        $extension = strtolower($file->extension() ?: 'jpg');

        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $extension = 'jpg';
        }

        $filename = Str::uuid()->toString().'.'.$extension;
        $path = $file->storeAs('media', $filename, 'public');

        if ($path === false) {
            return back()->withInput()->with('error', 'Gambar gagal disimpan. Silakan coba lagi.');
        }

        MediaAsset::query()->create([
            'path' => $path,
            'disk' => 'public',
            'alt_text' => $request->validated('alt_text'),
            'original_name' => Str::limit($file->getClientOriginalName(), 120, ''),
            'mime_type' => (string) $file->getMimeType(),
            'size_bytes' => (int) $file->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'Gambar berhasil diunggah ke Media Library.');
    }

    public function edit(MediaAsset $media): View
    {
        $this->authorize('update', $media);

        return view('admin.media.edit', [
            'asset' => $media->load('uploader'),
            'usageCount' => $media->usageCount(),
        ]);
    }

    public function update(UpdateMediaRequest $request, MediaAsset $media): RedirectResponse
    {
        $this->authorize('update', $media);

        $media->update([
            'alt_text' => $request->validated('alt_text'),
        ]);

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'Metadata alt text gambar berhasil diperbarui.');
    }

    public function destroy(MediaAsset $media): RedirectResponse
    {
        $this->authorize('delete', $media);

        if ($media->usageCount() > 0) {
            return redirect()
                ->route('admin.media.index')
                ->with('error', 'Gambar tidak dapat dihapus karena masih digunakan oleh menu, promo, atau galeri.');
        }

        $media->deleteFile();
        $media->delete();

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'Gambar berhasil dihapus dari Media Library.');
    }
}
