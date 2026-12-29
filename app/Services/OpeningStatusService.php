<?php

namespace App\Services;

use App\Models\SiteSetting;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class OpeningStatusService
{
    /**
     * Hitung status buka/tutup berdasarkan jam operasional di Site Settings.
     *
     * @return array{is_open: bool, state: string, label: string, short_label: string, detail: string, checked_at: string}
     */
    public function current(?CarbonInterface $at = null): array
    {
        $timezone = config('sela.timezone', 'Asia/Jakarta');
        $now = $at ? Carbon::instance($at) : Carbon::now();
        $now = $now->copy()->timezone($timezone);

        $settings = $this->settings();
        $closure = $settings['temporary_closure'] ?? [];

        if (! empty($closure['enabled'])) {
            $message = trim((string) ($closure['message'] ?? ''));

            return [
                'is_open' => false,
                'state' => 'temporarily_closed',
                'label' => 'Tutup Sementara',
                'short_label' => 'Tutup Sementara',
                'detail' => $message !== '' ? $message : 'Sela Coffee Space sedang tutup sementara.',
                'checked_at' => $now->toIso8601String(),
            ];
        }

        $days = $this->days($settings);
        $today = $days->get($now->dayOfWeekIso);

        if ($today && empty($today['closed'])) {
            [$openAt, $closeAt] = $this->window($now, (string) $today['open'], (string) $today['close']);

            if ($now->betweenIncluded($openAt, $closeAt)) {
                $open = format_time_id($today['open']);
                $close = format_time_id($today['close']);

                return [
                    'is_open' => true,
                    'state' => 'open',
                    'label' => "Buka • {$open}–{$close}",
                    'short_label' => 'Buka',
                    'detail' => "Sedang buka hingga pukul {$close} WIB.",
                    'checked_at' => $now->toIso8601String(),
                ];
            }

            if ($now->lt($openAt)) {
                $open = format_time_id($today['open']);

                return [
                    'is_open' => false,
                    'state' => 'closed',
                    'label' => "Tutup • Buka {$open}",
                    'short_label' => 'Tutup',
                    'detail' => "Buka hari ini pukul {$open} WIB.",
                    'checked_at' => $now->toIso8601String(),
                ];
            }
        }

        $next = $this->nextOpening($now, $days);

        if ($next === null) {
            return [
                'is_open' => false,
                'state' => 'closed',
                'label' => 'Tutup',
                'short_label' => 'Tutup',
                'detail' => 'Jadwal buka belum tersedia.',
                'checked_at' => $now->toIso8601String(),
            ];
        }

        $open = format_time_id($next['time']);
        $label = $next['days_ahead'] === 1
            ? "Tutup • Buka {$open}"
            : 'Tutup • Buka '.$next['day_name'].' '.$open;

        $when = match ($next['days_ahead']) {
            1 => 'besok',
            2 => 'lusa',
            default => 'hari '.$next['day_name'],
        };

        return [
            'is_open' => false,
            'state' => 'closed',
            'label' => $label,
            'short_label' => 'Tutup',
            'detail' => "Buka kembali {$when} pukul {$open} WIB.",
            'checked_at' => $now->toIso8601String(),
        ];
    }

    /**
     * Kelompokkan jam buka harian untuk ditampilkan di halaman publik.
     *
     * @return array<int, array{label: string, hours: string, closed: bool}>
     */
    public function groupedHours(): array
    {
        $days = $this->days($this->settings());
        $groups = [];
        $current = null;

        for ($day = 1; $day <= 7; $day++) {
            $row = $days->get($day);
            $closed = ! $row || ! empty($row['closed']);
            $signature = $closed ? 'closed' : ($row['open'].'-'.$row['close']);

            if ($current !== null && $current['signature'] === $signature) {
                $current['end'] = $day;
                $groups[array_key_last($groups)] = $current;

                continue;
            }

            $current = ['signature' => $signature, 'start' => $day, 'end' => $day, 'closed' => $closed, 'open' => $row['open'] ?? null, 'close' => $row['close'] ?? null];
            $groups[] = $current;
        }

        $names = config('sela.days');

        return array_map(function (array $group) use ($names): array {
            $label = $group['start'] === $group['end']
                ? $names[$group['start']]
                : $names[$group['start']].' – '.$names[$group['end']];

            return [
                'label' => $label,
                'hours' => $group['closed']
                    ? 'Tutup'
                    : format_time_id($group['open']).' – '.format_time_id($group['close']).' WIB',
                'closed' => $group['closed'],
            ];
        }, $groups);
    }

    /**
     * @return array<string, mixed>
     */
    public function settings(): array
    {
        return [
            'hours' => SiteSetting::get('hours', config('sela.defaults.hours')),
            'temporary_closure' => SiteSetting::get('temporary_closure', config('sela.defaults.temporary_closure')),
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return Collection<int, array<string, mixed>>
     */
    private function days(array $settings): Collection
    {
        return collect($settings['hours']['days'] ?? [])->keyBy('day');
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function window(Carbon $day, string $open, string $close): array
    {
        $timezone = config('sela.timezone', 'Asia/Jakarta');
        $date = $day->toDateString();

        $openAt = Carbon::parse($date.' '.$open, $timezone);
        $closeAt = Carbon::parse($date.' '.$close, $timezone);

        if ($closeAt->lessThanOrEqualTo($openAt)) {
            $closeAt->addDay();
        }

        return [$openAt, $closeAt];
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $days
     * @return array{day_name: string, time: string, days_ahead: int}|null
     */
    private function nextOpening(Carbon $now, Collection $days): ?array
    {
        $names = config('sela.days');

        for ($offset = 1; $offset <= 8; $offset++) {
            $dayNumber = (($now->dayOfWeekIso - 1 + $offset) % 7) + 1;
            $row = $days->get($dayNumber);

            if (! $row || ! empty($row['closed'])) {
                continue;
            }

            return [
                'day_name' => $names[$dayNumber] ?? '',
                'time' => (string) $row['open'],
                'days_ahead' => $offset,
            ];
        }

        return null;
    }
}
