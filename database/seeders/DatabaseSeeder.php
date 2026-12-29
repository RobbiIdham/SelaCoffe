<?php

namespace Database\Seeders;

use App\Enums\PromotionStatus;
use App\Enums\ReservationArea;
use App\Enums\ReservationStatus;
use App\Enums\StockStatus;
use App\Enums\UserRole;
use App\Models\Gallery;
use App\Models\MediaAsset;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Promotion;
use App\Models\Reservation;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\ReservationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed aplikasi Sela Coffee Space.
     */
    public function run(ReservationService $reservationService): void
    {
        $owner = User::query()->updateOrCreate(
            ['email' => 'owner@sela.coffee'],
            [
                'name' => 'Raka Adiputra',
                'password' => 'password',
                'role' => UserRole::Owner,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'staff@sela.coffee'],
            [
                'name' => 'Nadia Kusuma',
                'password' => 'password',
                'role' => UserRole::Staff,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $media = $this->seedMedia($owner->id);
        $this->seedSettings($owner->id);

        $categories = [
            'kopi' => MenuCategory::query()->updateOrCreate(
                ['slug' => 'kopi'],
                ['name' => 'Kopi Signature', 'sort_order' => 1, 'is_active' => true],
            ),
            'non-kopi' => MenuCategory::query()->updateOrCreate(
                ['slug' => 'non-kopi'],
                ['name' => 'Non-Kopi', 'sort_order' => 2, 'is_active' => true],
            ),
            'pastry' => MenuCategory::query()->updateOrCreate(
                ['slug' => 'pastry'],
                ['name' => 'Pastry & Camilan', 'sort_order' => 3, 'is_active' => true],
            ),
        ];

        $menuItems = [
            [
                'slug' => 'es-kopi-sela-gula-aren',
                'category' => 'kopi',
                'media' => 'seed-menu-es-kopi.jpg',
                'name' => 'Es Kopi Sela Gula Aren',
                'price' => 28000,
                'description' => 'Espresso house blend Gayo–Flores dengan susu segar dan gula aren organik khas Sela.',
                'stock_status' => StockStatus::Available,
                'tags' => ['Signature', 'Less Sugar'],
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'ceremonial-oat-matcha',
                'category' => 'non-kopi',
                'media' => 'seed-menu-matcha.jpg',
                'name' => 'Ceremonial Oat Matcha',
                'price' => 36000,
                'description' => 'Matcha Uji ceremonial dikocok dengan oat milk lembut, tanpa tambahan pemanis.',
                'stock_status' => StockStatus::Available,
                'tags' => ['Signature', 'Dairy-Free', 'Less Sugar'],
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'v60-gayo-pantan-musara',
                'category' => 'kopi',
                'media' => 'seed-menu-v60.jpg',
                'name' => 'V60 Gayo Pantan Musara',
                'price' => 34000,
                'description' => 'Single origin washed Gayo dengan profil jeruk mandarin, teh hitam, dan finish manis.',
                'stock_status' => StockStatus::LowStock,
                'tags' => ['Dairy-Free', 'Less Sugar'],
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'slug' => 'french-butter-croissant',
                'category' => 'pastry',
                'media' => 'seed-menu-croissant.jpg',
                'name' => 'French Butter Croissant',
                'price' => 28000,
                'description' => 'Croissant berlapis mentega Prancis, dipanggang segar setiap pagi hingga renyah di luar.',
                'stock_status' => StockStatus::Available,
                'tags' => ['Signature'],
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'espresso-tonic-yuzu',
                'category' => 'kopi',
                'media' => 'seed-menu-tonic.jpg',
                'name' => 'Espresso Tonic Yuzu',
                'price' => 32000,
                'description' => 'Espresso double shot di atas tonic dingin dan sirup yuzu buatan sendiri.',
                'stock_status' => StockStatus::Available,
                'tags' => ['Dairy-Free', 'Less Sugar'],
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'slug' => 'almond-pain-au-chocolat',
                'category' => 'pastry',
                'media' => 'seed-menu-pain-chocolat.jpg',
                'name' => 'Almond Pain au Chocolat',
                'price' => 35000,
                'description' => 'Pastry cokelat hitam dengan krim almond panggang dan taburan gula halus.',
                'stock_status' => StockStatus::SoldOut,
                'tags' => ['Signature'],
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($menuItems as $item) {
            MenuItem::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'media_id' => $media[$item['media']]->id,
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'description' => $item['description'],
                    'stock_status' => $item['stock_status'],
                    'tags' => $item['tags'],
                    'is_featured' => $item['is_featured'],
                    'sort_order' => $item['sort_order'],
                ],
            );
        }

        $this->seedPromotions($media);
        $this->seedGalleries($media);
        $this->seedTestimonials();

        if (Reservation::query()->doesntExist()) {
            $this->seedReservations($reservationService);
        }
    }

    /**
     * Salin foto contoh ke storage publik dan daftarkan di Media Library.
     *
     * @return array<string, MediaAsset>
     */
    private function seedMedia(int $ownerId): array
    {
        $assets = [
            'seed-hero.jpg' => ['source' => 'hero.jpg', 'alt' => 'Es Kopi Sela dan croissant hangat di atas piring keramik'],
            'seed-interior.jpg' => ['source' => 'interior.jpg', 'alt' => 'Interior ruang kerja Sela Coffee Space dengan meja kayu dan cahaya alami'],
            'seed-location.jpg' => ['source' => 'location.jpg', 'alt' => 'Tampak luar dan patio Sela Coffee Space di Jalan Senopati'],
            'seed-menu-es-kopi.jpg' => ['source' => 'menu-es-kopi.jpg', 'alt' => 'Es Kopi Sela Gula Aren dalam gelas kaca'],
            'seed-menu-matcha.jpg' => ['source' => 'menu-matcha.jpg', 'alt' => 'Ceremonial Oat Matcha hijau dalam gelas keramik'],
            'seed-menu-v60.jpg' => ['source' => 'menu-v60.jpg', 'alt' => 'Seduhan manual brew V60 Gayo Pantan Musara'],
            'seed-menu-croissant.jpg' => ['source' => 'menu-croissant.jpg', 'alt' => 'French Butter Croissant keemasan'],
            'seed-menu-tonic.jpg' => ['source' => 'menu-tonic.jpg', 'alt' => 'Espresso Tonic Yuzu dengan es batu dan irisan jeruk'],
            'seed-menu-pain-chocolat.jpg' => ['source' => 'menu-pain-chocolat.jpg', 'alt' => 'Almond Pain au Chocolat dengan taburan gula halus'],
            'seed-gallery-work.jpg' => ['source' => 'gallery-work.jpg', 'alt' => 'Work corner Sela Coffee Space dengan colokan di tiap meja'],
            'seed-gallery-patio.jpg' => ['source' => 'gallery-patio.jpg', 'alt' => 'Area patio teduh Sela Coffee Space'],
            'seed-gallery-barista.jpg' => ['source' => 'gallery-barista.jpg', 'alt' => 'Barista Sela Coffee Space sedang menyeduh kopi'],
        ];

        $disk = Storage::disk('public');
        $result = [];

        foreach ($assets as $target => $meta) {
            $sourcePath = database_path('seeders/images/'.$meta['source']);

            if (! is_file($sourcePath)) {
                throw new RuntimeException("File gambar seed tidak ditemukan: {$sourcePath}");
            }

            $storagePath = 'media/'.$target;
            $contents = file_get_contents($sourcePath);

            if ($contents === false) {
                throw new RuntimeException("Gagal membaca file gambar seed: {$sourcePath}");
            }

            $disk->put($storagePath, $contents);

            $result[$target] = MediaAsset::query()->updateOrCreate(
                ['path' => $storagePath],
                [
                    'disk' => 'public',
                    'alt_text' => $meta['alt'],
                    'original_name' => $meta['source'],
                    'mime_type' => 'image/jpeg',
                    'size_bytes' => strlen($contents),
                    'uploaded_by' => $ownerId,
                ],
            );
        }

        return $result;
    }

    private function seedSettings(int $ownerId): void
    {
        foreach (config('sela.defaults') as $key => $value) {
            SiteSetting::put($key, $value, $ownerId);
        }
    }

    /**
     * @param  array<string, MediaAsset>  $media
     */
    private function seedPromotions(array $media): void
    {
        $now = Carbon::now();

        $promotions = [
            [
                'slug' => 'paket-kerja-pagi-v60-croissant',
                'title' => 'Paket Kerja Pagi: V60 + Croissant',
                'content' => 'Mulai pagi dengan seduhan V60 Gayo Pantan Musara dan French Butter Croissant hangat. Termasuk meja kerja dekat stopkontak dan refill air mineral selama 2 jam.',
                'media_id' => $media['seed-menu-v60.jpg']->id,
                'badge_text' => 'BERLAKU S/D '.$now->copy()->addDays(14)->translatedFormat('d M Y'),
                'schedule_note' => 'Setiap Hari • 07.00–11.00 WIB',
                'price_label' => 'Rp 55.000',
                'cta_label' => 'Reservasi Sekarang',
                'is_featured' => true,
                'status' => PromotionStatus::Published,
                'starts_at' => $now->copy()->subDays(3),
                'ends_at' => $now->copy()->addDays(14)->endOfDay(),
            ],
            [
                'slug' => 'sela-cupping-session',
                'title' => 'Sela Cupping Session: Jelajah Kopi Gayo',
                'content' => 'Sesi cupping santai bersama head barista kami untuk mencicipi tiga profil sangrai biji Gayo Pantan Musara. Kuota terbatas 12 peserta setiap sesi Sabtu pagi.',
                'media_id' => $media['seed-hero.jpg']->id,
                'badge_text' => 'KAPASITAS 12 PESERTA',
                'schedule_note' => 'Sabtu • 09.00–10.30 WIB',
                'price_label' => 'Gratis untuk tamu reservasi',
                'cta_label' => 'Amankan Kursi',
                'is_featured' => false,
                'status' => PromotionStatus::Published,
                'starts_at' => $now->copy()->subDay(),
                'ends_at' => $now->copy()->addDays(21)->endOfDay(),
            ],
            [
                'slug' => 'diskon-akhir-pekan-spesial',
                'title' => 'Diskon Akhir Pekan Spesial',
                'content' => 'Promo contoh yang sudah melewati tanggal berakhir sehingga otomatis tersembunyi dari landing page meskipun berstatus Published.',
                'media_id' => null,
                'badge_text' => 'PROMO BERAKHIR',
                'schedule_note' => 'Sabtu & Minggu',
                'price_label' => 'Diskon 20%',
                'cta_label' => 'Reservasi Sekarang',
                'is_featured' => false,
                'status' => PromotionStatus::Published,
                'starts_at' => $now->copy()->subMonth(),
                'ends_at' => $now->copy()->subDay(),
            ],
            [
                'slug' => 'menu-musiman-baru',
                'title' => 'Menu Musiman Baru (Draft)',
                'content' => 'Draft promo untuk peluncuran menu musiman mendatang. Belum tampil di halaman publik sampai diubah menjadi Published.',
                'media_id' => null,
                'badge_text' => 'SEGERA HADIR',
                'schedule_note' => 'Akan diumumkan',
                'price_label' => 'Mulai Rp 32.000',
                'cta_label' => 'Nantikan',
                'is_featured' => false,
                'status' => PromotionStatus::Draft,
                'starts_at' => $now->copy()->addWeek(),
                'ends_at' => $now->copy()->addMonth(),
            ],
            [
                'slug' => 'promo-kemerdekaan-arsip',
                'title' => 'Promo Kemerdekaan (Arsip)',
                'content' => 'Arsip promo yang sudah selesai dilaksanakan.',
                'media_id' => null,
                'badge_text' => null,
                'schedule_note' => 'Agustus 2026',
                'price_label' => 'Paket Hemat',
                'cta_label' => 'Selesai',
                'is_featured' => false,
                'status' => PromotionStatus::Archived,
                'starts_at' => $now->copy()->subMonths(4),
                'ends_at' => $now->copy()->subMonths(4)->addWeeks(2),
            ],
        ];

        foreach ($promotions as $promotion) {
            Promotion::query()->updateOrCreate(
                ['slug' => $promotion['slug']],
                $promotion,
            );
        }
    }

    /**
     * @param  array<string, MediaAsset>  $media
     */
    private function seedGalleries(array $media): void
    {
        $galleries = [
            [
                'media_id' => $media['seed-gallery-work.jpg']->id,
                'caption' => 'Work Corner dengan cahaya pagi & stopkontak di tiap kursi.',
                'sort_order' => 1,
            ],
            [
                'media_id' => $media['seed-gallery-patio.jpg']->id,
                'caption' => 'Patio taman teduh untuk ngobrol santai dan rehat siang.',
                'sort_order' => 2,
            ],
            [
                'media_id' => $media['seed-gallery-barista.jpg']->id,
                'caption' => 'Barista kami menyeduh manual brew V60 satuan per cangkir.',
                'sort_order' => 3,
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::query()->updateOrCreate(
                ['media_id' => $gallery['media_id']],
                [
                    'caption' => $gallery['caption'],
                    'sort_order' => $gallery['sort_order'],
                    'is_visible' => true,
                ],
            );
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'author_name' => 'Raka Pratama',
                'author_role' => 'Product Designer',
                'rating' => 5,
                'quote' => 'Wi-Fi kencang, colokan di tiap meja, dan V60-nya juara. Sela jadi tempat kerja favorit saya sejak pukul tujuh pagi.',
                'sort_order' => 1,
            ],
            [
                'author_name' => 'Dinda Larasati',
                'author_role' => 'Content Writer',
                'rating' => 5,
                'quote' => 'Suasananya tenang dan stok menu selalu jujur di web. Datang langsung tidak pernah kecewa karena tahu mana yang masih tersedia.',
                'sort_order' => 2,
            ],
            [
                'author_name' => 'Bima Wijaya',
                'author_role' => 'Software Engineer',
                'rating' => 5,
                'quote' => 'Reservasi online-nya cepat, langsung dapat kode referensi dan konfirmasi WhatsApp. Croissant-nya juga wajib dicoba.',
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(
                ['author_name' => $testimonial['author_name']],
                [
                    'author_role' => $testimonial['author_role'],
                    'rating' => $testimonial['rating'],
                    'quote' => $testimonial['quote'],
                    'is_visible' => true,
                    'sort_order' => $testimonial['sort_order'],
                ],
            );
        }
    }

    private function seedReservations(ReservationService $reservationService): void
    {
        $tomorrow = Carbon::now(config('sela.timezone'))->addDay();

        $samples = [
            [
                'guest_name' => 'Nadia Kusuma',
                'whatsapp_number' => '6281234567890',
                'party_size' => 4,
                'reserved_at' => $tomorrow->copy()->setTime(10, 0),
                'area_preference' => ReservationArea::WorkCorner,
                'notes' => 'Butuh meja dekat stopkontak untuk rapat daring.',
            ],
            [
                'guest_name' => 'Fajar Ramadhan',
                'whatsapp_number' => '6281398765432',
                'party_size' => 2,
                'reserved_at' => $tomorrow->copy()->setTime(13, 0),
                'area_preference' => ReservationArea::Indoor,
                'notes' => null,
            ],
            [
                'guest_name' => 'Sinta Maharani',
                'whatsapp_number' => '6281512345678',
                'party_size' => 6,
                'reserved_at' => $tomorrow->copy()->setTime(16, 0),
                'area_preference' => ReservationArea::Outdoor,
                'notes' => 'Merayakan ulang tahun kecil, mohon meja patio yang teduh.',
            ],
        ];

        foreach ($samples as $sample) {
            $reservation = $reservationService->create($sample);
            $reservation->update(['status' => ReservationStatus::Pending]);
        }

        $confirmed = $reservationService->create([
            'guest_name' => 'Raka Pratama',
            'whatsapp_number' => '6281711223344',
            'party_size' => 3,
            'reserved_at' => $tomorrow->copy()->setTime(11, 0),
            'area_preference' => ReservationArea::Indoor,
            'notes' => null,
        ]);
        $confirmed->update([
            'status' => ReservationStatus::Confirmed,
            'internal_note' => 'Siapkan meja jendela nomor 4.',
            'handled_by' => User::query()->where('email', 'staff@sela.coffee')->value('id'),
        ]);

        $completed = $reservationService->create([
            'guest_name' => 'Dinda Larasati',
            'whatsapp_number' => '6281988776655',
            'party_size' => 2,
            'reserved_at' => Carbon::now(config('sela.timezone'))->subDay()->setTime(9, 0),
            'area_preference' => ReservationArea::WorkCorner,
            'notes' => null,
        ]);
        $completed->update(['status' => ReservationStatus::Completed]);

        $cancelled = $reservationService->create([
            'guest_name' => 'Bima Wijaya',
            'whatsapp_number' => '6281200112233',
            'party_size' => 5,
            'reserved_at' => $tomorrow->copy()->setTime(19, 0),
            'area_preference' => ReservationArea::Outdoor,
            'notes' => null,
        ]);
        $cancelled->update(['status' => ReservationStatus::Cancelled]);
    }
}
