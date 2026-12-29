<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const DAYS = [1, 2, 3, 4, 5, 6, 7];

    public function edit(): View
    {
        $this->authorize('viewAny', SiteSetting::class);

        $settings = [];

        foreach (config('sela.defaults') as $key => $default) {
            $settings[$key] = SiteSetting::get($key, $default);
        }

        $days = config('sela.days');

        return view('admin.settings.edit', compact('settings', 'days'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorize('update', SiteSetting::class);

        $section = (string) $request->input('section', '');

        $value = match ($section) {
            'hero' => $this->validatedHero($request),
            'about' => $this->validatedAbout($request),
            'facilities' => $this->validatedFacilities($request),
            'contact' => $this->validatedContact($request),
            'hours' => $this->validatedHours($request),
            'announcement' => $this->validatedAnnouncement($request),
            'temporary_closure' => $this->validatedClosure($request),
            'seo' => $this->validatedSeo($request),
            default => throw ValidationException::withMessages(['section' => 'Bagian pengaturan tidak dikenal.']),
        };

        SiteSetting::put($section, $value, $request->user()->id);

        return redirect()
            ->to(route('admin.settings.edit').'#section-'.$section)
            ->with('success', 'Pengaturan berhasil disimpan. Halaman publik telah diperbarui otomatis.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedHero(Request $request): array
    {
        $validated = $request->validate([
            'hero.badge' => ['nullable', 'string', 'max:120'],
            'hero.headline' => ['required', 'string', 'max:160'],
            'hero.subheadline' => ['required', 'string', 'max:700'],
            'hero.fresh_label' => ['nullable', 'string', 'max:60'],
            'hero.blend_note' => ['nullable', 'string', 'max:120'],
            'hero.image' => ['nullable', 'string', 'max:255'],
            'hero.image_alt' => ['nullable', 'string', 'max:180'],
            'hero.highlights' => ['nullable', 'array', 'max:6'],
            'hero.highlights.*.icon' => ['nullable', 'string', 'max:40'],
            'hero.highlights.*.label' => ['nullable', 'string', 'max:80'],
            'hero.marquee' => ['nullable', 'string', 'max:600'],
        ], [
            'hero.headline.required' => 'Headline hero wajib diisi.',
            'hero.subheadline.required' => 'Deskripsi singkat hero wajib diisi.',
        ]);

        $hero = $validated['hero'];

        $highlights = collect($hero['highlights'] ?? [])
            ->filter(fn ($item): bool => is_array($item) && filled($item['label'] ?? null))
            ->map(fn (array $item): array => [
                'icon' => filled($item['icon'] ?? null) ? trim((string) $item['icon']) : 'check_circle',
                'label' => trim((string) $item['label']),
            ])
            ->values()
            ->take(6)
            ->all();

        $marquee = collect(preg_split('/\r\n|\r|\n/', (string) ($hero['marquee'] ?? '')) ?: [])
            ->map(fn (string $line): string => trim($line))
            ->filter(fn (string $line): bool => $line !== '')
            ->unique()
            ->take(10)
            ->values()
            ->all();

        return [
            'badge' => trim((string) ($hero['badge'] ?? '')),
            'headline' => trim((string) $hero['headline']),
            'subheadline' => trim((string) $hero['subheadline']),
            'fresh_label' => trim((string) ($hero['fresh_label'] ?? '')),
            'blend_note' => trim((string) ($hero['blend_note'] ?? '')),
            'image' => filled($hero['image'] ?? null) ? (string) $hero['image'] : null,
            'image_alt' => trim((string) ($hero['image_alt'] ?? '')),
            'highlights' => $highlights,
            'marquee' => $marquee,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedAbout(Request $request): array
    {
        $validated = $request->validate([
            'about.eyebrow' => ['nullable', 'string', 'max:60'],
            'about.title' => ['required', 'string', 'max:160'],
            'about.body' => ['required', 'string', 'max:1000'],
            'about.image' => ['nullable', 'string', 'max:255'],
            'about.image_alt' => ['nullable', 'string', 'max:180'],
        ], [
            'about.title.required' => 'Judul bagian Tentang Sela wajib diisi.',
            'about.body.required' => 'Narasi Tentang Sela wajib diisi.',
        ]);

        $about = $validated['about'];

        return [
            'eyebrow' => trim((string) ($about['eyebrow'] ?? '')),
            'title' => trim((string) $about['title']),
            'body' => trim((string) $about['body']),
            'image' => filled($about['image'] ?? null) ? (string) $about['image'] : null,
            'image_alt' => trim((string) ($about['image_alt'] ?? '')),
        ];
    }

    /**
     * @return array<int, array{icon: string, title: string, description: string}>
     */
    private function validatedFacilities(Request $request): array
    {
        $validated = $request->validate([
            'facilities' => ['required', 'array', 'min:1', 'max:12'],
            'facilities.*.icon' => ['nullable', 'string', 'max:40'],
            'facilities.*.title' => ['required', 'string', 'max:80'],
            'facilities.*.description' => ['required', 'string', 'max:220'],
        ], [
            'facilities.required' => 'Tambahkan minimal satu fasilitas.',
            'facilities.min' => 'Tambahkan minimal satu fasilitas.',
            'facilities.*.title.required' => 'Nama fasilitas wajib diisi.',
            'facilities.*.description.required' => 'Deskripsi fasilitas wajib diisi.',
        ]);

        return collect($validated['facilities'])
            ->map(fn (array $facility): array => [
                'icon' => filled($facility['icon'] ?? null) ? trim((string) $facility['icon']) : 'check_circle',
                'title' => trim((string) $facility['title']),
                'description' => trim((string) $facility['description']),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedContact(Request $request): array
    {
        $contact = (array) $request->input('contact', []);
        $contact['whatsapp_number'] = normalize_phone($contact['whatsapp_number'] ?? '');
        $request->merge(['contact' => $contact]);

        $validated = $request->validate([
            'contact.address' => ['required', 'string', 'max:255'],
            'contact.maps_url' => ['required', 'string', 'max:500', 'url'],
            'contact.map_image' => ['nullable', 'string', 'max:255'],
            'contact.map_image_alt' => ['nullable', 'string', 'max:180'],
            'contact.map_caption' => ['nullable', 'string', 'max:120'],
            'contact.map_note' => ['nullable', 'string', 'max:200'],
            'contact.whatsapp_number' => ['required', 'string', 'regex:/^62[0-9]{8,13}$/'],
            'contact.whatsapp_event_message' => ['nullable', 'string', 'max:300'],
            'contact.instagram_url' => ['nullable', 'string', 'max:255', 'url'],
            'contact.tiktok_url' => ['nullable', 'string', 'max:255', 'url'],
            'contact.footer_tagline' => ['nullable', 'string', 'max:160'],
        ], [
            'contact.address.required' => 'Alamat lengkap wajib diisi.',
            'contact.maps_url.required' => 'Tautan Google Maps wajib diisi.',
            'contact.maps_url.url' => 'Tautan Google Maps harus berupa URL yang valid.',
            'contact.whatsapp_number.required' => 'Nomor WhatsApp reservasi wajib diisi.',
            'contact.whatsapp_number.regex' => 'Nomor WhatsApp tidak valid. Gunakan nomor Indonesia (mis. 0812... atau 62812...).',
            'contact.instagram_url.url' => 'URL Instagram harus valid.',
            'contact.tiktok_url.url' => 'URL TikTok harus valid.',
        ]);

        $data = $validated['contact'];

        foreach (['map_image_alt', 'map_caption', 'map_note', 'whatsapp_event_message', 'instagram_url', 'tiktok_url', 'footer_tagline'] as $field) {
            $data[$field] = trim((string) ($data[$field] ?? ''));
        }

        $data['map_image'] = filled($data['map_image'] ?? null) ? (string) $data['map_image'] : null;

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedHours(Request $request): array
    {
        $input = (array) $request->input('hours.days', []);
        $normalized = [];

        foreach (self::DAYS as $day) {
            $row = (array) ($input[$day] ?? []);
            $normalized[$day] = [
                'day' => $day,
                'closed' => filter_var($row['closed'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'open' => $row['open'] ?? null,
                'close' => $row['close'] ?? null,
            ];
        }

        // Jaga kompatibilitas jika form mengirim key berurutan 0..6.
        if ($input !== [] && ! array_key_exists(1, $input) && array_is_list($input)) {
            $normalized = [];

            foreach (self::DAYS as $index => $day) {
                $row = (array) ($input[$index] ?? []);
                $normalized[$day] = [
                    'day' => $day,
                    'closed' => filter_var($row['closed'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'open' => $row['open'] ?? null,
                    'close' => $row['close'] ?? null,
                ];
            }
        }

        $request->merge(['hours' => ['days' => $normalized]]);

        $validator = Validator::make($request->all(), [
            'hours.days' => ['required', 'array', 'size:7'],
            'hours.days.*.closed' => ['boolean'],
            'hours.days.*.open' => ['nullable', 'date_format:H:i'],
            'hours.days.*.close' => ['nullable', 'date_format:H:i'],
        ], [
            'hours.days.*.open.date_format' => 'Format jam buka harus HH:MM.',
            'hours.days.*.close.date_format' => 'Format jam tutup harus HH:MM.',
        ]);

        $validator->after(function ($validator) use ($normalized): void {
            foreach ($normalized as $day => $row) {
                if ($row['closed']) {
                    continue;
                }

                if (! filled($row['open'])) {
                    $validator->errors()->add("hours.days.{$day}.open", 'Jam buka wajib diisi untuk hari yang buka.');
                }

                if (! filled($row['close'])) {
                    $validator->errors()->add("hours.days.{$day}.close", 'Jam tutup wajib diisi untuk hari yang buka.');
                }

                if (filled($row['open']) && filled($row['close']) && $row['open'] === $row['close']) {
                    $validator->errors()->add("hours.days.{$day}.close", 'Jam tutup tidak boleh sama dengan jam buka.');
                }
            }
        });

        $validator->validate();

        $days = [];

        foreach (self::DAYS as $day) {
            $row = $normalized[$day];

            $days[] = [
                'day' => $day,
                'open' => $row['closed'] ? '00:00' : (string) $row['open'],
                'close' => $row['closed'] ? '00:00' : (string) $row['close'],
                'closed' => (bool) $row['closed'],
            ];
        }

        return [
            'timezone' => config('sela.timezone', 'Asia/Jakarta'),
            'days' => $days,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedAnnouncement(Request $request): array
    {
        $request->merge([
            'announcement' => [
                'enabled' => $request->boolean('announcement.enabled'),
                'title' => trim((string) $request->input('announcement.title', '')),
                'text' => trim((string) $request->input('announcement.text', '')),
            ],
        ]);

        $validator = Validator::make($request->all(), [
            'announcement.enabled' => ['boolean'],
            'announcement.title' => ['nullable', 'string', 'max:120'],
            'announcement.text' => ['nullable', 'string', 'max:600'],
        ]);

        $validator->after(function ($validator) use ($request): void {
            if (! $request->boolean('announcement.enabled')) {
                return;
            }

            if (! filled($request->input('announcement.title'))) {
                $validator->errors()->add('announcement.title', 'Judul banner wajib diisi saat banner diaktifkan.');
            }

            if (! filled($request->input('announcement.text'))) {
                $validator->errors()->add('announcement.text', 'Isi banner wajib diisi saat banner diaktifkan.');
            }
        });

        $validated = $validator->validate();

        return [
            'enabled' => (bool) $validated['announcement']['enabled'],
            'title' => $validated['announcement']['title'] ?? '',
            'text' => $validated['announcement']['text'] ?? '',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedClosure(Request $request): array
    {
        $request->merge([
            'temporary_closure' => [
                'enabled' => $request->boolean('temporary_closure.enabled'),
                'message' => trim((string) $request->input('temporary_closure.message', '')),
            ],
        ]);

        $validator = Validator::make($request->all(), [
            'temporary_closure.enabled' => ['boolean'],
            'temporary_closure.message' => ['nullable', 'string', 'max:400'],
        ]);

        $validator->after(function ($validator) use ($request): void {
            if ($request->boolean('temporary_closure.enabled') && ! filled($request->input('temporary_closure.message'))) {
                $validator->errors()->add('temporary_closure.message', 'Pesan tutup sementara wajib diisi saat mode tutup sementara diaktifkan.');
            }
        });

        $validated = $validator->validate();

        return [
            'enabled' => (bool) $validated['temporary_closure']['enabled'],
            'message' => (string) ($validated['temporary_closure']['message'] ?? ''),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedSeo(Request $request): array
    {
        $validated = $request->validate([
            'seo.title' => ['required', 'string', 'max:160'],
            'seo.description' => ['nullable', 'string', 'max:300'],
            'seo.og_image' => ['nullable', 'string', 'max:255'],
        ], [
            'seo.title.required' => 'Meta title wajib diisi.',
        ]);

        $seo = $validated['seo'];

        return [
            'title' => trim((string) $seo['title']),
            'description' => trim((string) ($seo['description'] ?? '')),
            'og_image' => filled($seo['og_image'] ?? null) ? (string) $seo['og_image'] : null,
        ];
    }
}
