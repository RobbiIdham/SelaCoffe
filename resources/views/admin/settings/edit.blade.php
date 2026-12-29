@extends('layouts.admin')

@section('title', 'Site Settings')
@section('eyebrow', 'Administrasi')
@section('heading', 'Site Settings &amp; Operasional')

@section('content')
    @php
        $hero = $settings['hero'] ?? [];
        $about = $settings['about'] ?? [];
        $facilities = $settings['facilities'] ?? [];
        $contact = $settings['contact'] ?? [];
        $hoursByDay = collect($settings['hours']['days'] ?? [])->keyBy('day');
        $announcement = $settings['announcement'] ?? [];
        $closure = $settings['temporary_closure'] ?? [];
        $seo = $settings['seo'] ?? [];

        $oldSection = old('section');
        $highlightRows = $oldSection === 'hero' ? (old('hero.highlights') ?? []) : ($hero['highlights'] ?? []);
        $facilityRows = $oldSection === 'facilities' ? (old('facilities') ?? []) : $facilities;

        $sectionNav = [
            'hero' => ['label' => 'Hero', 'icon' => 'campaign'],
            'about' => ['label' => 'Tentang Sela', 'icon' => 'info'],
            'facilities' => ['label' => 'Fasilitas', 'icon' => 'deck'],
            'contact' => ['label' => 'Kontak & Lokasi', 'icon' => 'location_on'],
            'hours' => ['label' => 'Jam Buka', 'icon' => 'schedule'],
            'announcement' => ['label' => 'Banner Info', 'icon' => 'notifications'],
            'temporary_closure' => ['label' => 'Tutup Sementara', 'icon' => 'event_busy'],
            'seo' => ['label' => 'SEO & Open Graph', 'icon' => 'search'],
        ];
    @endphp

    <nav class="flex flex-wrap items-center gap-gutter-sm" aria-label="Navigasi bagian pengaturan">
        @foreach ($sectionNav as $key => $meta)
            <a href="#section-{{ $key }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-sm text-light-on-surface hover:bg-light-surface-container transition-colors">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ $meta['icon'] }}</span>
                {{ $meta['label'] }}
            </a>
        @endforeach
    </nav>

    {{-- HERO --}}
    <form id="section-hero" method="POST" action="{{ route('admin.settings.update') }}" class="sela-card p-gutter-lg flex flex-col gap-gutter-md scroll-mt-24">
        @csrf
        @method('PUT')
        <input type="hidden" name="section" value="hero">
        <div class="flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-full bg-light-surface-variant text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">campaign</span>
            </span>
            <div>
                <h2 class="font-headline text-title-lg text-light-primary">Hero &amp; Identitas Utama</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Teks utama, visual, highlight, dan strip marquee di bagian paling atas landing page.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Badge Atas</span>
                    <input type="text" name="hero[badge]" value="{{ old('hero.badge', $hero['badge'] ?? '') }}" maxlength="120" class="sela-input">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Headline <span class="text-light-error">*</span></span>
                    <input type="text" name="hero[headline]" value="{{ old('hero.headline', $hero['headline'] ?? '') }}" required maxlength="160" class="sela-input">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Subheadline <span class="text-light-error">*</span></span>
                    <textarea name="hero[subheadline]" rows="3" required maxlength="700" class="sela-textarea">{{ old('hero.subheadline', $hero['subheadline'] ?? '') }}</textarea>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="sela-label">Label Fresh (badge kuning)</span>
                        <input type="text" name="hero[fresh_label]" value="{{ old('hero.fresh_label', $hero['fresh_label'] ?? '') }}" maxlength="60" placeholder="FRESH AT 07.00 WIB" class="sela-input">
                    </label>
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="sela-label">Catatan Blend</span>
                        <input type="text" name="hero[blend_note]" value="{{ old('hero.blend_note', $hero['blend_note'] ?? '') }}" maxlength="120" class="sela-input">
                    </label>
                </div>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Strip Marquee (satu frasa per baris, maksimal 10)</span>
                    <textarea name="hero[marquee]" rows="5" maxlength="600" class="sela-textarea font-mono text-mono-md">{{ old('hero.marquee', implode("\n", $hero['marquee'] ?? [])) }}</textarea>
                </label>
            </div>

            <div class="lg:col-span-4 flex flex-col gap-gutter-md">
                @php
                    $heroImageValue = old('hero.image', $hero['image'] ?? '');
                    $heroImageUrl = $heroImageValue ? media_url($heroImageValue) : null;
                @endphp
                <div class="flex flex-col gap-gutter-sm p-gutter-md rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                    <span class="sela-label">Gambar Hero</span>
                    <input type="hidden" id="hero-image" name="hero[image]" value="{{ $heroImageValue }}" data-media-input>
                    <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container h-40 flex items-center justify-center">
                        <img id="hero-image-preview" src="{{ $heroImageUrl ?? asset('images/placeholder.svg') }}" alt="Pratinjau gambar hero" class="w-full h-full object-cover {{ $heroImageUrl ? '' : 'opacity-40 p-6' }}">
                    </div>
                    <button type="button" class="sela-btn-secondary py-gutter-xs" data-media-open data-media-target="hero-image" data-media-preview="hero-image-preview" data-media-mode="path">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">perm_media</span>
                        Pilih dari Media Library
                    </button>
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-on-surface-variant">Alt Text Gambar</span>
                        <input type="text" name="hero[image_alt]" value="{{ old('hero.image_alt', $hero['image_alt'] ?? '') }}" maxlength="180" class="sela-input-sm">
                    </label>
                </div>

                <div class="flex flex-col gap-gutter-sm p-gutter-md rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                    <span class="sela-label">Highlight Cepat (maks. 6)</span>
                    <div class="flex flex-col gap-gutter-sm" data-repeater="hero-highlights">
                        @foreach ($highlightRows as $index => $row)
                            <div class="flex items-start gap-gutter-xs" data-repeater-row>
                                <div class="flex-1 grid grid-cols-5 gap-gutter-xs">
                                    <input type="text" name="hero[highlights][{{ $index }}][icon]" value="{{ $row['icon'] ?? '' }}" maxlength="40" placeholder="Ikon (mis. wifi)" class="sela-input-sm col-span-2" aria-label="Nama ikon highlight {{ $loop->iteration }}">
                                    <input type="text" name="hero[highlights][{{ $index }}][label]" value="{{ $row['label'] ?? '' }}" maxlength="80" placeholder="Label highlight" class="sela-input-sm col-span-3" aria-label="Label highlight {{ $loop->iteration }}">
                                </div>
                                <button type="button" class="p-1.5 rounded-full text-light-error hover:bg-light-error-container shrink-0" data-repeater-remove aria-label="Hapus highlight">
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="sela-btn-ghost border border-light-outline-variant w-fit" data-repeater-add="hero-highlights" data-repeater-next="{{ count($highlightRows) }}">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                        Tambah Highlight
                    </button>
                    <template data-repeater-template="hero-highlights">
                        <div class="flex items-start gap-gutter-xs" data-repeater-row>
                            <div class="flex-1 grid grid-cols-5 gap-gutter-xs">
                                <input type="text" name="hero[highlights][__INDEX__][icon]" value="check_circle" maxlength="40" placeholder="Ikon (mis. wifi)" class="sela-input-sm col-span-2" aria-label="Nama ikon highlight">
                                <input type="text" name="hero[highlights][__INDEX__][label]" value="" maxlength="80" placeholder="Label highlight" class="sela-input-sm col-span-3" aria-label="Label highlight">
                            </div>
                            <button type="button" class="p-1.5 rounded-full text-light-error hover:bg-light-error-container shrink-0" data-repeater-remove aria-label="Hapus highlight">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="sela-btn-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                Simpan Hero
            </button>
        </div>
    </form>

    {{-- ABOUT --}}
    <form id="section-about" method="POST" action="{{ route('admin.settings.update') }}" class="sela-card p-gutter-lg flex flex-col gap-gutter-md scroll-mt-24">
        @csrf
        @method('PUT')
        <input type="hidden" name="section" value="about">
        <div class="flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-full bg-light-surface-variant text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">info</span>
            </span>
            <div>
                <h2 class="font-headline text-title-lg text-light-primary">Tentang Sela</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Narasi filosofi kafe dan visual pendamping di bagian "Tentang Sela".</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Eyebrow</span>
                    <input type="text" name="about[eyebrow]" value="{{ old('about.eyebrow', $about['eyebrow'] ?? '') }}" maxlength="60" placeholder="TENTANG SELA" class="sela-input">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Judul <span class="text-light-error">*</span></span>
                    <input type="text" name="about[title]" value="{{ old('about.title', $about['title'] ?? '') }}" required maxlength="160" class="sela-input">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Narasi <span class="text-light-error">*</span></span>
                    <textarea name="about[body]" rows="4" required maxlength="1000" class="sela-textarea">{{ old('about.body', $about['body'] ?? '') }}</textarea>
                </label>
            </div>

            <div class="lg:col-span-4 flex flex-col gap-gutter-sm p-gutter-md rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                @php
                    $aboutImageValue = old('about.image', $about['image'] ?? '');
                    $aboutImageUrl = $aboutImageValue ? media_url($aboutImageValue) : null;
                @endphp
                <span class="sela-label">Gambar Tentang Sela</span>
                <input type="hidden" id="about-image" name="about[image]" value="{{ $aboutImageValue }}" data-media-input>
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container h-40 flex items-center justify-center">
                    <img id="about-image-preview" src="{{ $aboutImageUrl ?? asset('images/placeholder.svg') }}" alt="Pratinjau gambar tentang" class="w-full h-full object-cover {{ $aboutImageUrl ? '' : 'opacity-40 p-6' }}">
                </div>
                <button type="button" class="sela-btn-secondary py-gutter-xs" data-media-open data-media-target="about-image" data-media-preview="about-image-preview" data-media-mode="path">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">perm_media</span>
                    Pilih dari Media Library
                </button>
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-on-surface-variant">Alt Text Gambar</span>
                    <input type="text" name="about[image_alt]" value="{{ old('about.image_alt', $about['image_alt'] ?? '') }}" maxlength="180" class="sela-input-sm">
                </label>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="sela-btn-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                Simpan Tentang Sela
            </button>
        </div>
    </form>

    {{-- FACILITIES --}}
    <form id="section-facilities" method="POST" action="{{ route('admin.settings.update') }}" class="sela-card p-gutter-lg flex flex-col gap-gutter-md scroll-mt-24">
        @csrf
        @method('PUT')
        <input type="hidden" name="section" value="facilities">
        <div class="flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-full bg-light-surface-variant text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">deck</span>
            </span>
            <div>
                <h2 class="font-headline text-title-lg text-light-primary">Fasilitas Kafe</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Daftar fasilitas aktif yang tampil di grid bagian "Tentang Sela" (1–12 item).</p>
            </div>
        </div>

        <div class="flex flex-col gap-gutter-sm" data-repeater="facilities">
            @foreach ($facilityRows as $index => $facility)
                <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-start p-gutter-sm rounded-lg bg-light-surface-container-low border border-light-outline-variant" data-repeater-row>
                    <div class="md:col-span-2">
                        <label class="sr-only" for="facility-icon-{{ $index }}">Ikon fasilitas {{ $loop->iteration }}</label>
                        <input id="facility-icon-{{ $index }}" type="text" name="facilities[{{ $index }}][icon]" value="{{ $facility['icon'] ?? '' }}" maxlength="40" placeholder="Ikon (mis. wifi)" class="sela-input-sm">
                    </div>
                    <div class="md:col-span-3">
                        <label class="sr-only" for="facility-title-{{ $index }}">Nama fasilitas {{ $loop->iteration }}</label>
                        <input id="facility-title-{{ $index }}" type="text" name="facilities[{{ $index }}][title]" value="{{ $facility['title'] ?? '' }}" required maxlength="80" placeholder="Nama fasilitas" class="sela-input-sm">
                    </div>
                    <div class="md:col-span-6">
                        <label class="sr-only" for="facility-desc-{{ $index }}">Deskripsi fasilitas {{ $loop->iteration }}</label>
                        <input id="facility-desc-{{ $index }}" type="text" name="facilities[{{ $index }}][description]" value="{{ $facility['description'] ?? '' }}" required maxlength="220" placeholder="Deskripsi singkat fasilitas" class="sela-input-sm">
                    </div>
                    <div class="md:col-span-1 flex md:justify-end">
                        <button type="button" class="p-1.5 rounded-full text-light-error hover:bg-light-error-container" data-repeater-remove aria-label="Hapus fasilitas">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <template data-repeater-template="facilities">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-start p-gutter-sm rounded-lg bg-light-surface-container-low border border-light-outline-variant" data-repeater-row>
                <div class="md:col-span-2">
                    <input type="text" name="facilities[__INDEX__][icon]" value="check_circle" maxlength="40" placeholder="Ikon (mis. wifi)" class="sela-input-sm" aria-label="Ikon fasilitas">
                </div>
                <div class="md:col-span-3">
                    <input type="text" name="facilities[__INDEX__][title]" value="" required maxlength="80" placeholder="Nama fasilitas" class="sela-input-sm" aria-label="Nama fasilitas">
                </div>
                <div class="md:col-span-6">
                    <input type="text" name="facilities[__INDEX__][description]" value="" required maxlength="220" placeholder="Deskripsi singkat fasilitas" class="sela-input-sm" aria-label="Deskripsi fasilitas">
                </div>
                <div class="md:col-span-1 flex md:justify-end">
                    <button type="button" class="p-1.5 rounded-full text-light-error hover:bg-light-error-container" data-repeater-remove aria-label="Hapus fasilitas">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                    </button>
                </div>
            </div>
        </template>

        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <button type="button" class="sela-btn-ghost border border-light-outline-variant" data-repeater-add="facilities" data-repeater-next="{{ count($facilityRows) }}">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                Tambah Fasilitas
            </button>
            <button type="submit" class="sela-btn-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                Simpan Fasilitas
            </button>
        </div>
    </form>

    {{-- CONTACT --}}
    <form id="section-contact" method="POST" action="{{ route('admin.settings.update') }}" class="sela-card p-gutter-lg flex flex-col gap-gutter-md scroll-mt-24">
        @csrf
        @method('PUT')
        <input type="hidden" name="section" value="contact">
        <div class="flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-full bg-light-surface-variant text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
            </span>
            <div>
                <h2 class="font-headline text-title-lg text-light-primary">Kontak, Lokasi &amp; Media Sosial</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Alamat, Google Maps, nomor WhatsApp reservasi/event, tautan sosial, dan teks footer.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs sm:col-span-2">
                    <span class="sela-label">Alamat Lengkap <span class="text-light-error">*</span></span>
                    <input type="text" name="contact[address]" value="{{ old('contact.address', $contact['address'] ?? '') }}" required maxlength="255" class="sela-input">
                </label>
                <label class="flex flex-col gap-gutter-xs sm:col-span-2">
                    <span class="sela-label">Tautan Google Maps <span class="text-light-error">*</span></span>
                    <input type="url" name="contact[maps_url]" value="{{ old('contact.maps_url', $contact['maps_url'] ?? '') }}" required maxlength="500" class="sela-input">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Nomor WhatsApp Reservasi <span class="text-light-error">*</span></span>
                    <input type="text" name="contact[whatsapp_number]" value="{{ old('contact.whatsapp_number', $contact['whatsapp_number'] ?? '') }}" required maxlength="20" placeholder="6281234567890" class="sela-input font-mono text-mono-md">
                    <span class="font-label text-label-sm text-light-on-surface-variant">Format Indonesia: 08xx atau 628xx (otomatis dinormalisasi ke 62…).</span>
                </label>
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Pesan Default WhatsApp Event</span>
                    <input type="text" name="contact[whatsapp_event_message]" value="{{ old('contact.whatsapp_event_message', $contact['whatsapp_event_message'] ?? '') }}" maxlength="300" class="sela-input">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">URL Instagram</span>
                    <input type="url" name="contact[instagram_url]" value="{{ old('contact.instagram_url', $contact['instagram_url'] ?? '') }}" maxlength="255" class="sela-input">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">URL TikTok</span>
                    <input type="url" name="contact[tiktok_url]" value="{{ old('contact.tiktok_url', $contact['tiktok_url'] ?? '') }}" maxlength="255" class="sela-input">
                </label>
                <label class="flex flex-col gap-gutter-xs sm:col-span-2">
                    <span class="sela-label">Tagline Footer</span>
                    <input type="text" name="contact[footer_tagline]" value="{{ old('contact.footer_tagline', $contact['footer_tagline'] ?? '') }}" maxlength="160" class="sela-input">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Caption Foto Lokasi</span>
                    <input type="text" name="contact[map_caption]" value="{{ old('contact.map_caption', $contact['map_caption'] ?? '') }}" maxlength="120" class="sela-input">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Catatan Foto Lokasi</span>
                    <input type="text" name="contact[map_note]" value="{{ old('contact.map_note', $contact['map_note'] ?? '') }}" maxlength="200" class="sela-input">
                </label>
            </div>

            <div class="lg:col-span-4 flex flex-col gap-gutter-sm p-gutter-md rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                @php
                    $mapImageValue = old('contact.map_image', $contact['map_image'] ?? '');
                    $mapImageUrl = $mapImageValue ? media_url($mapImageValue) : null;
                @endphp
                <span class="sela-label">Gambar Lokasi / Peta</span>
                <input type="hidden" id="contact-map-image" name="contact[map_image]" value="{{ $mapImageValue }}" data-media-input>
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container h-40 flex items-center justify-center">
                    <img id="contact-map-image-preview" src="{{ $mapImageUrl ?? asset('images/placeholder.svg') }}" alt="Pratinjau gambar lokasi" class="w-full h-full object-cover {{ $mapImageUrl ? '' : 'opacity-40 p-6' }}">
                </div>
                <button type="button" class="sela-btn-secondary py-gutter-xs" data-media-open data-media-target="contact-map-image" data-media-preview="contact-map-image-preview" data-media-mode="path">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">perm_media</span>
                    Pilih dari Media Library
                </button>
                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-on-surface-variant">Alt Text Gambar Lokasi</span>
                    <input type="text" name="contact[map_image_alt]" value="{{ old('contact.map_image_alt', $contact['map_image_alt'] ?? '') }}" maxlength="180" class="sela-input-sm">
                </label>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="sela-btn-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                Simpan Kontak &amp; Lokasi
            </button>
        </div>
    </form>

    {{-- HOURS --}}
    <form id="section-hours" method="POST" action="{{ route('admin.settings.update') }}" class="sela-card p-gutter-lg flex flex-col gap-gutter-md scroll-mt-24">
        @csrf
        @method('PUT')
        <input type="hidden" name="section" value="hours">
        <div class="flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-full bg-light-surface-variant text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">schedule</span>
            </span>
            <div>
                <h2 class="font-headline text-title-lg text-light-primary">Jam Operasional Mingguan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Status buka/tutup di landing page dihitung otomatis dari jadwal ini (zona waktu Asia/Jakarta).</p>
            </div>
        </div>

        <div class="flex flex-col divide-y divide-light-outline-variant">
            @foreach ($days as $dayNumber => $dayName)
                @php
                    $savedDay = $hoursByDay->get($dayNumber) ?? ['open' => '07:00', 'close' => '22:00', 'closed' => false];
                    $isClosed = $oldSection === 'hours'
                        ? (bool) old("hours.days.{$dayNumber}.closed", false)
                        : (bool) ($savedDay['closed'] ?? false);
                    $openValue = $oldSection === 'hours' ? old("hours.days.{$dayNumber}.open", $savedDay['open'] ?? '') : ($savedDay['open'] ?? '');
                    $closeValue = $oldSection === 'hours' ? old("hours.days.{$dayNumber}.close", $savedDay['close'] ?? '') : ($savedDay['close'] ?? '');
                @endphp
                <div class="py-gutter-sm grid grid-cols-1 sm:grid-cols-12 gap-gutter-sm items-center">
                    <div class="sm:col-span-4 flex items-center gap-gutter-sm">
                        <input type="checkbox" id="day-closed-{{ $dayNumber }}" name="hours[days][{{ $dayNumber }}][closed]" value="1" @checked($isClosed) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                        <label for="day-closed-{{ $dayNumber }}" class="font-title text-title-md text-light-on-surface">{{ $dayName }}</label>
                        <span class="font-label text-label-sm text-light-on-surface-variant">(centang jika tutup)</span>
                    </div>
                    <label class="sm:col-span-4 flex items-center gap-gutter-sm">
                        <span class="font-label text-label-sm text-light-on-surface-variant w-12">Buka</span>
                        <input type="time" name="hours[days][{{ $dayNumber }}][open]" value="{{ $openValue }}" class="sela-input-sm tabular-nums">
                    </label>
                    <label class="sm:col-span-4 flex items-center gap-gutter-sm">
                        <span class="font-label text-label-sm text-light-on-surface-variant w-12">Tutup</span>
                        <input type="time" name="hours[days][{{ $dayNumber }}][close]" value="{{ $closeValue }}" class="sela-input-sm tabular-nums">
                    </label>
                </div>
            @endforeach
        </div>

        <div class="flex justify-end">
            <button type="submit" class="sela-btn-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                Simpan Jam Buka
            </button>
        </div>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-start">
        {{-- ANNOUNCEMENT --}}
        <form id="section-announcement" method="POST" action="{{ route('admin.settings.update') }}" class="sela-card p-gutter-lg flex flex-col gap-gutter-md scroll-mt-24">
            @csrf
            @method('PUT')
            <input type="hidden" name="section" value="announcement">
            <div class="flex items-center gap-gutter-sm">
                <span class="w-9 h-9 rounded-full bg-light-surface-variant text-light-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">notifications</span>
                </span>
                <div>
                    <h2 class="font-headline text-title-lg text-light-primary">Banner Info / Libur Khusus</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Tampil sebagai banner kuning di bagian lokasi.</p>
                </div>
            </div>

            @php
                $announcementEnabled = $oldSection === 'announcement'
                    ? (bool) old('announcement.enabled', false)
                    : (bool) ($announcement['enabled'] ?? false);
            @endphp
            <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
                <input type="checkbox" name="announcement[enabled]" value="1" @checked($announcementEnabled) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                <span class="font-body text-body-md text-light-on-surface">Aktifkan banner pemberitahuan</span>
            </label>
            <label class="flex flex-col gap-gutter-xs">
                <span class="sela-label">Judul Banner</span>
                <input type="text" name="announcement[title]" value="{{ old('announcement.title', $announcement['title'] ?? '') }}" maxlength="120" class="sela-input">
            </label>
            <label class="flex flex-col gap-gutter-xs">
                <span class="sela-label">Isi Pemberitahuan</span>
                <textarea name="announcement[text]" rows="3" maxlength="600" class="sela-textarea">{{ old('announcement.text', $announcement['text'] ?? '') }}</textarea>
            </label>
            <div class="flex justify-end">
                <button type="submit" class="sela-btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    Simpan Banner
                </button>
            </div>
        </form>

        {{-- TEMPORARY CLOSURE --}}
        <form id="section-temporary_closure" method="POST" action="{{ route('admin.settings.update') }}" class="sela-card p-gutter-lg flex flex-col gap-gutter-md scroll-mt-24">
            @csrf
            @method('PUT')
            <input type="hidden" name="section" value="temporary_closure">
            <div class="flex items-center gap-gutter-sm">
                <span class="w-9 h-9 rounded-full bg-light-error-container text-light-on-error-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">event_busy</span>
                </span>
                <div>
                    <h2 class="font-headline text-title-lg text-light-primary">Mode Tutup Sementara</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Mengubah status live menjadi "Tutup Sementara" dan menampilkan peringatan di landing page.</p>
                </div>
            </div>

            @php
                $closureEnabled = $oldSection === 'temporary_closure'
                    ? (bool) old('temporary_closure.enabled', false)
                    : (bool) ($closure['enabled'] ?? false);
            @endphp
            <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
                <input type="checkbox" name="temporary_closure[enabled]" value="1" @checked($closureEnabled) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                <span class="font-body text-body-md text-light-on-surface">Aktifkan status tutup sementara</span>
            </label>
            <label class="flex flex-col gap-gutter-xs">
                <span class="sela-label">Pesan untuk Pengunjung</span>
                <textarea name="temporary_closure[message]" rows="3" maxlength="400" class="sela-textarea">{{ old('temporary_closure.message', $closure['message'] ?? '') }}</textarea>
            </label>
            <div class="flex justify-end">
                <button type="submit" class="sela-btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    Simpan Status Tutup
                </button>
            </div>
        </form>
    </div>

    {{-- SEO --}}
    <form id="section-seo" method="POST" action="{{ route('admin.settings.update') }}" class="sela-card p-gutter-lg flex flex-col gap-gutter-md scroll-mt-24">
        @csrf
        @method('PUT')
        <input type="hidden" name="section" value="seo">
        <div class="flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-full bg-light-surface-variant text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
            </span>
            <div>
                <h2 class="font-headline text-title-lg text-light-primary">SEO &amp; Open Graph</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Meta title, meta description, dan gambar Open Graph yang tampil saat tautan dibagikan.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Meta Title <span class="text-light-error">*</span></span>
                    <input type="text" name="seo[title]" value="{{ old('seo.title', $seo['title'] ?? '') }}" required maxlength="160" class="sela-input">
                </label>
                <label class="flex flex-col gap-gutter-xs">
                    <span class="sela-label">Meta Description</span>
                    <textarea name="seo[description]" rows="3" maxlength="300" class="sela-textarea">{{ old('seo.description', $seo['description'] ?? '') }}</textarea>
                </label>
            </div>
            <div class="lg:col-span-4 flex flex-col gap-gutter-sm p-gutter-md rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                @php
                    $ogImageValue = old('seo.og_image', $seo['og_image'] ?? '');
                    $ogImageUrl = $ogImageValue ? media_url($ogImageValue) : null;
                @endphp
                <span class="sela-label">Gambar Open Graph</span>
                <input type="hidden" id="seo-og-image" name="seo[og_image]" value="{{ $ogImageValue }}" data-media-input>
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container h-36 flex items-center justify-center">
                    <img id="seo-og-image-preview" src="{{ $ogImageUrl ?? asset('images/placeholder.svg') }}" alt="Pratinjau gambar Open Graph" class="w-full h-full object-cover {{ $ogImageUrl ? '' : 'opacity-40 p-6' }}">
                </div>
                <button type="button" class="sela-btn-secondary py-gutter-xs" data-media-open data-media-target="seo-og-image" data-media-preview="seo-og-image-preview" data-media-mode="path">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">perm_media</span>
                    Pilih dari Media Library
                </button>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="sela-btn-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                Simpan SEO
            </button>
        </div>
    </form>
@endsection
