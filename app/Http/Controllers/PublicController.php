<?php

namespace App\Http\Controllers;

use App\Services\OpeningStatusService;
use App\Services\PublicContentService;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function __construct(
        private PublicContentService $content,
        private OpeningStatusService $openingStatus,
    ) {}

    public function home(): View
    {
        $content = $this->content->content();
        $openStatus = $this->openingStatus->current();
        $groupedHours = $this->openingStatus->groupedHours();

        $timezone = config('sela.timezone', 'Asia/Jakarta');
        $now = Carbon::now($timezone);
        $candidate = $now->copy()->addHour()->startOfHour();

        if ($candidate->hour < 7 || $candidate->gte($now->copy()->setTime(21, 0))) {
            $defaultDate = $now->copy()->addDay()->toDateString();
            $defaultTime = '10:00';
        } else {
            $defaultDate = $candidate->toDateString();
            $defaultTime = $candidate->format('H:i');
        }

        return view('public.home', [
            'content' => $content,
            'settings' => $content['settings'],
            'openStatus' => $openStatus,
            'groupedHours' => $groupedHours,
            'defaultDate' => $defaultDate,
            'defaultTime' => $defaultTime,
            'todayDate' => $now->toDateString(),
        ]);
    }
}
