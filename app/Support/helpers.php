<?php

use App\Models\MediaAsset;
use App\Models\SiteSetting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

if (! function_exists('media_url')) {
    /**
     * Ubah path file di disk publik menjadi URL yang bisa dirender.
     */
    function media_url(?string $path, ?string $fallback = null): string
    {
        $path = is_string($path) ? trim($path) : '';

        if ($path === '') {
            return $fallback ?? asset('images/placeholder.svg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//') || str_starts_with($path, 'data:') || str_starts_with($path, '/')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('media_asset_url')) {
    /**
     * URL dari model/array MediaAsset.
     */
    function media_asset_url(MediaAsset|array|null $media, ?string $fallback = null): string
    {
        if ($media instanceof MediaAsset) {
            return media_url($media->path, $fallback);
        }

        if (is_array($media)) {
            return media_url($media['path'] ?? null, $fallback);
        }

        return $fallback ?? asset('images/placeholder.svg');
    }
}

if (! function_exists('media_asset_alt')) {
    function media_asset_alt(MediaAsset|array|null $media, string $fallback = ''): string
    {
        if ($media instanceof MediaAsset) {
            return $media->alt_text ?: $fallback;
        }

        if (is_array($media)) {
            return ($media['alt_text'] ?? null) ?: $fallback;
        }

        return $fallback;
    }
}

if (! function_exists('format_rupiah')) {
    function format_rupiah(int|float|string|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('normalize_phone')) {
    /**
     * Normalisasi nomor Indonesia menjadi format internasional tanpa tanda "+".
     */
    function normalize_phone(?string $number): string
    {
        $digits = preg_replace('/\D+/', '', (string) $number) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $number, string $message = ''): string
    {
        $number = normalize_phone($number);
        $url = 'https://wa.me/'.$number;

        if ($message !== '') {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return SiteSetting::get($key, $default ?? config("sela.defaults.{$key}"));
    }
}

if (! function_exists('local_time')) {
    /**
     * Parse tanggal/waktu apa pun menjadi Carbon di zona Asia/Jakarta.
     */
    function local_time(mixed $value): Carbon
    {
        $tz = config('sela.timezone', 'Asia/Jakarta');

        if ($value instanceof DateTimeInterface) {
            return Carbon::instance($value)->timezone($tz);
        }

        return Carbon::parse((string) $value)->timezone($tz);
    }
}

if (! function_exists('format_time_id')) {
    /**
     * "07:00" -> "07.00"
     */
    function format_time_id(?string $time): string
    {
        return str_replace(':', '.', (string) $time);
    }
}

if (! function_exists('initials')) {
    function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $letters = array_map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)), array_slice($parts, 0, 2));

        return implode('', $letters) ?: '?';
    }
}
