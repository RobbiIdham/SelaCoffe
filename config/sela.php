<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Zona Waktu Operasional
    |--------------------------------------------------------------------------
    */

    'timezone' => 'Asia/Jakarta',

    /*
    |--------------------------------------------------------------------------
    | Label preferensi menu yang tersedia di CMS
    |--------------------------------------------------------------------------
    */

    'menu_tags' => ['Signature', 'Less Sugar', 'Dairy-Free'],

    'limits' => [
        'max_party_size' => 20,
        'media_max_kb' => 2048,
    ],

    'days' => [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ],

    /*
    |--------------------------------------------------------------------------
    | Nilai awal Site Settings (key => jsonb value)
    |--------------------------------------------------------------------------
    */

    'defaults' => [

        'hero' => [
            'badge' => 'Kopi Spesialti & Ruang Kerja Tenang',
            'headline' => 'Ruang Kopi & Jeda di Tengah Kota.',
            'subheadline' => 'Seduhan biji lokal pilihan setiap pagi, roti panggang hangat, dan sudut kerja nyaman dengan ketersediaan menu serta meja yang diperbarui langsung oleh barista kami.',
            'fresh_label' => 'FRESH AT 07.00 WIB',
            'blend_note' => 'House Blend Arabika Gayo & Flores',
            'image' => 'media/seed-hero.jpg',
            'image_alt' => 'Es Kopi Sela dan croissant hangat di atas piring keramik',
            'highlights' => [
                ['icon' => 'check_circle', 'label' => 'Stok Menu Real-Time'],
                ['icon' => 'wifi', 'label' => 'Wi-Fi 150 Mbps'],
                ['icon' => 'power', 'label' => 'Stopkontak Tiap Meja'],
            ],
            'marquee' => [
                'ES KOPI SELA',
                'MANUAL BREW V60',
                'OAT MATCHA LATTE',
                'BUTTER CROISSANT',
                'WORK CORNER & PATIO',
            ],
        ],

        'about' => [
            'eyebrow' => 'TENTANG SELA',
            'title' => 'Lebih dari Sekadar Cangkir Kopi, Tempat Momen dan Fokus Terjaga.',
            'body' => 'Kami merancang Sela sebagai jeda di antara padatnya hari Anda. Mulai dari pencahayaan pagi yang hangat, akustik ruangan yang tenang, hingga transparansi stok menu agar Anda tidak pernah kecewa saat memesan.',
            'image' => 'media/seed-interior.jpg',
            'image_alt' => 'Interior ruang kerja Sela Coffee Space dengan meja kayu dan cahaya alami',
        ],

        'facilities' => [
            [
                'icon' => 'wifi',
                'title' => 'Wi-Fi Dedicated 150 Mbps',
                'description' => 'Stabil untuk rapat daring dan unggah file besar.',
            ],
            [
                'icon' => 'power',
                'title' => 'Stopkontak Tiap Meja',
                'description' => 'Tersedia di seluruh meja indoor dan work corner.',
            ],
            [
                'icon' => 'deck',
                'title' => 'Area Indoor & Patio',
                'description' => 'Pilihan ruang ber-AC tenang atau taman teduh.',
            ],
            [
                'icon' => 'mosque',
                'title' => 'Mushola & Parkir Luas',
                'description' => 'Mushola bersih ber-AC serta area parkir aman.',
            ],
        ],

        'contact' => [
            'address' => 'Jl. Senopati No. 48, Kebayoran Baru, Jakarta Selatan 12190',
            'maps_url' => 'https://maps.google.com/?q=Jl.+Senopati+No.+48+Jakarta+Selatan',
            'map_image' => 'media/seed-location.jpg',
            'map_image_alt' => 'Tampak luar dan patio Sela Coffee Space di Jalan Senopati',
            'map_caption' => 'Sela Coffee Space — Senopati',
            'map_note' => '4.9 ★ (420+ ulasan tamu) • Parkir Mobil & Motor Tersedia',
            'whatsapp_number' => '6281234567890',
            'whatsapp_event_message' => 'Halo Sela Coffee Space, saya ingin tanya ketersediaan acara khusus.',
            'instagram_url' => 'https://instagram.com/selacoffeespace',
            'tiktok_url' => 'https://tiktok.com/@selacoffeespace',
            'footer_tagline' => 'Coffee Space & Ruang Jeda • Kebayoran Baru, Jakarta Selatan',
        ],

        'hours' => [
            'timezone' => 'Asia/Jakarta',
            'days' => [
                ['day' => 1, 'open' => '07:00', 'close' => '22:00', 'closed' => false],
                ['day' => 2, 'open' => '07:00', 'close' => '22:00', 'closed' => false],
                ['day' => 3, 'open' => '07:00', 'close' => '22:00', 'closed' => false],
                ['day' => 4, 'open' => '07:00', 'close' => '22:00', 'closed' => false],
                ['day' => 5, 'open' => '07:00', 'close' => '22:00', 'closed' => false],
                ['day' => 6, 'open' => '08:00', 'close' => '23:00', 'closed' => false],
                ['day' => 7, 'open' => '08:00', 'close' => '23:00', 'closed' => false],
            ],
        ],

        'announcement' => [
            'enabled' => true,
            'title' => 'Info Jam Operasional Akhir Tahun',
            'text' => 'Sela tetap buka normal pukul 07.00 – 22.00 WIB. Khusus 1 Januari 2027 buka mulai pukul 09.00 WIB.',
        ],

        'temporary_closure' => [
            'enabled' => false,
            'message' => 'Sela Coffee Space sedang tutup sementara. Kami akan segera mengabarkan kembali jam buka normal melalui kanal resmi kami.',
        ],

        'seo' => [
            'title' => 'Sela — Coffee Space & Ruang Jeda',
            'description' => 'Sela Coffee Space di Kebayoran Baru, Jakarta Selatan. Kopi spesialti, pastry hangat, Wi-Fi kencang, dan ruang kerja tenang dengan ketersediaan menu real-time serta reservasi meja online.',
            'og_image' => 'media/seed-hero.jpg',
        ],
    ],
];
