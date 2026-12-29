<?php

namespace App\Http\Requests;

use App\Enums\PromotionStatus;
use App\Models\Promotion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $promotion = $this->route('promotion');

        if ($promotion instanceof Promotion) {
            return $this->user()->can('update', $promotion);
        }

        return $this->user()->can('create', Promotion::class);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:140'],
            'slug' => ['nullable', 'string', 'max:140', 'alpha_dash'],
            'content' => ['required', 'string', 'max:4000'],
            'media_id' => ['nullable', 'integer', 'exists:media_assets,id'],
            'badge_text' => ['nullable', 'string', 'max:80'],
            'schedule_note' => ['nullable', 'string', 'max:120'],
            'price_label' => ['nullable', 'string', 'max:80'],
            'cta_label' => ['nullable', 'string', 'max:60'],
            'is_featured' => ['boolean'],
            'status' => ['required', Rule::enum(PromotionStatus::class)],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul promo wajib diisi.',
            'content.required' => 'Konten promo wajib diisi.',
            'status.required' => 'Status promo wajib dipilih.',
            'starts_at.required' => 'Waktu mulai tayang wajib diisi.',
            'starts_at.date' => 'Waktu mulai tayang tidak valid.',
            'ends_at.required' => 'Waktu selesai tayang wajib diisi.',
            'ends_at.date' => 'Waktu selesai tayang tidak valid.',
            'ends_at.after' => 'Waktu selesai wajib lebih besar daripada waktu mulai.',
            'media_id.exists' => 'Media yang dipilih tidak ditemukan.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
        ];
    }
}
