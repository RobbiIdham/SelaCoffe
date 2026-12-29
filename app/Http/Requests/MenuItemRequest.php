<?php

namespace App\Http\Requests;

use App\Enums\StockStatus;
use App\Models\MenuItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        $menuItem = $this->route('menuItem');

        if ($menuItem instanceof MenuItem) {
            return $this->user()->can('update', $menuItem);
        }

        return $this->user()->can('create', MenuItem::class);
    }

    protected function prepareForValidation(): void
    {
        $tags = $this->input('tags', []);
        $tags = is_array($tags) ? $tags : [$tags];

        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
            'sort_order' => $this->filled('sort_order') ? (int) $this->input('sort_order') : 0,
            'tags' => array_values(array_unique(array_filter(array_map(
                fn ($tag) => is_string($tag) ? trim($tag) : '',
                $tags
            )))),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'category_id' => ['required', 'integer', 'exists:menu_categories,id'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'description' => ['nullable', 'string', 'max:1000'],
            'media_id' => ['nullable', 'integer', 'exists:media_assets,id'],
            'stock_status' => ['required', Rule::enum(StockStatus::class)],
            'tags' => ['nullable', 'array', 'max:8'],
            'tags.*' => ['string', 'max:30'],
            'is_featured' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:99999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama menu wajib diisi.',
            'category_id.required' => 'Kategori menu wajib dipilih.',
            'category_id.exists' => 'Kategori menu tidak ditemukan.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'media_id.exists' => 'Media yang dipilih tidak ditemukan.',
            'stock_status.required' => 'Status stok wajib dipilih.',
            'stock_status.enum' => 'Status stok tidak valid.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama menu',
            'category_id' => 'kategori',
            'price' => 'harga',
            'description' => 'deskripsi',
            'media_id' => 'foto menu',
            'stock_status' => 'status stok',
            'tags' => 'label preferensi',
            'is_featured' => 'menu unggulan',
            'sort_order' => 'urutan tampil',
        ];
    }
}
