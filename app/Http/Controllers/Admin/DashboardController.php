<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Enums\StockStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MenuItem;
use App\Models\Promotion;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $timezone = config('sela.timezone', 'Asia/Jakarta');
        $startOfDay = Carbon::now($timezone)->startOfDay();
        $endOfDay = Carbon::now($timezone)->endOfDay();

        $stats = [
            'active_menus' => MenuItem::query()->count(),
            'sold_out' => MenuItem::query()->where('stock_status', StockStatus::SoldOut->value)->count(),
            'pending_today' => Reservation::query()
                ->where('status', ReservationStatus::Pending->value)
                ->whereBetween('reserved_at', [$startOfDay, $endOfDay])
                ->count(),
            'active_promos' => Promotion::query()->published()->count(),
        ];

        $upcoming = Reservation::query()
            ->with('handler')
            ->whereIn('status', [ReservationStatus::Pending->value, ReservationStatus::Confirmed->value])
            ->where('reserved_at', '>=', Carbon::now($timezone))
            ->orderBy('reserved_at')
            ->limit(6)
            ->get();

        $soldOutItems = MenuItem::query()
            ->with(['category', 'media'])
            ->where('stock_status', StockStatus::SoldOut->value)
            ->orderBy('name')
            ->limit(6)
            ->get();

        $livePromos = Promotion::query()
            ->published()
            ->orderBy('ends_at')
            ->get();

        $recentLogs = $request->user()->isOwner()
            ? AuditLog::query()->with('actor')->latest('id')->limit(8)->get()
            : collect();

        return view('admin.dashboard', compact('stats', 'upcoming', 'soldOutItems', 'livePromos', 'recentLogs'));
    }
}
