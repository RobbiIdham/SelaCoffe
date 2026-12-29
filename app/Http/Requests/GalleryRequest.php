<?php

namespace App\Http\Requests;

use App\Models\Gallery;
use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $gallery = $this->route('gallery');

        if ($gallery instanceof Gallery) {
            return $this->user()->can('update', $gallery);
        }

        return $this->user()->can('create', Gallery::class);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_visible' => $this->boolean('is_visible'),
            'sort_order' => $this->filled('sort_order') ? (int) $this->input('sort_order') : 0,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'media_id' => ['required', 'integer', 'exists:media_assets,id'],
            'caption' => ['required', 'string', 'max:200'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
            'is_visible' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'media_id.required' => 'Pilih salah satu foto dari Media Library.',
            'media_id.exists' => 'Media yang dipilih tidak ditemukan.',
            'caption.required' => 'Caption foto wajib diisi.',
        ];
    }
}
