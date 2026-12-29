<?php

namespace App\Http\Requests;

use App\Models\MediaAsset;
use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', MediaAsset::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $maxKb = (int) config('sela.limits.media_max_kb', 2048);

        return [
            'file' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:'.$maxKb],
            'alt_text' => ['nullable', 'string', 'max:160'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'Pilih file gambar yang akan diunggah.',
            'file.image' => 'File harus berupa gambar.',
            'file.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'file.mimetypes' => 'Tipe MIME gambar tidak valid. Gunakan JPG, PNG, atau WEBP.',
            'file.max' => 'Ukuran gambar maksimal 2 MB.',
            'file.uploaded' => 'Gagal mengunggah gambar. Pastikan ukurannya tidak melebihi 2 MB.',
        ];
    }
}
