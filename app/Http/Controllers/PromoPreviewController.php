<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use App\Services\OpeningStatusService;
use App\Services\PublicContentService;
use Illuminate\View\View;

class PromoPreviewController extends Controller
{
    public function show(Promotion $promotion): View
    {
        return view('public.promo-preview', [
            'promotion' => $promotion->load('media'),
            'settings' => app(PublicContentService::class)->settings(),
            'openStatus' => app(OpeningStatusService::class)->current(),
        ]);
    }
}
