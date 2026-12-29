<?php

namespace App\Http\Requests;

use App\Enums\ReservationArea;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'whatsapp_number' => normalize_phone($this->input('whatsapp_number')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $maxGuests = (int) config('sela.limits.max_party_size', 20);

        return [
            'guest_name' => ['required', 'string', 'min:2', 'max:100'],
            'whatsapp_number' => ['required', 'string', 'regex:/^628[0-9]{7,12}$/'],
            'party_size' => ['required', 'integer', 'min:1', 'max:'.$maxGuests],
            'reservation_date' => ['required', 'date_format:Y-m-d'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'area_preference' => ['required', Rule::enum(ReservationArea::class)],
            'notes' => ['nullable', 'string', 'max:500'],
            'website' => ['nullable', 'string', 'max:0'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $reservedAt = $this->reservedAt();

                if ($reservedAt === null || $reservedAt->lessThanOrEqualTo(Carbon::now())) {
                    $validator->errors()->add('reservation_time', 'Tanggal dan jam kedatangan tidak boleh di masa lalu.');
                }
            },
        ];
    }

    public function reservedAt(): ?Carbon
    {
        $timezone = config('sela.timezone', 'Asia/Jakarta');
        $date = (string) $this->input('reservation_date');
        $time = (string) $this->input('reservation_time');

        $reservedAt = Carbon::createFromFormat('Y-m-d H:i', "{$date} {$time}", $timezone);

        return $reservedAt instanceof Carbon ? $reservedAt : null;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'guest_name.required' => 'Nama lengkap wajib diisi.',
            'guest_name.min' => 'Nama lengkap minimal 2 karakter.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp_number.regex' => 'Format nomor WhatsApp tidak valid. Gunakan nomor Indonesia, misalnya 0812xxxxxxxx.',
            'party_size.required' => 'Jumlah tamu wajib diisi.',
            'party_size.min' => 'Jumlah tamu minimal 1 orang.',
            'party_size.max' => 'Untuk lebih dari 20 tamu, silakan hubungi kami melalui WhatsApp untuk inquiry event khusus.',
            'reservation_date.required' => 'Tanggal kunjungan wajib dipilih.',
            'reservation_date.date_format' => 'Format tanggal kunjungan tidak valid.',
            'reservation_time.required' => 'Jam kedatangan wajib diisi.',
            'reservation_time.date_format' => 'Format jam kedatangan tidak valid.',
            'area_preference.required' => 'Preferensi area wajib dipilih.',
            'area_preference.enum' => 'Preferensi area tidak valid.',
            'notes.max' => 'Catatan tambahan maksimal 500 karakter.',
            'website.max' => 'Pengajuan ditolak.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'guest_name' => 'nama lengkap',
            'whatsapp_number' => 'nomor WhatsApp',
            'party_size' => 'jumlah tamu',
            'reservation_date' => 'tanggal kunjungan',
            'reservation_time' => 'jam kedatangan',
            'area_preference' => 'preferensi area',
            'notes' => 'catatan tambahan',
        ];
    }
}
