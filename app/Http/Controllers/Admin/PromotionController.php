<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PromotionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\PromotionRequest;
use App\Models\Promotion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Promotion::class);

        $filters = [
            'status' => (string) $request->query('status', ''),
            'state' => (string) $request->query('state', ''),
            'search' => trim((string) $request->query('search', '')),
        ];

        $query = Promotion::query()->with('media')->orderByDesc('starts_at');

        if ($filters['status'] !== '' && PromotionStatus::tryFrom($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if ($filters['search'] !== '') {
            $term = '%'.mb_strtolower($filters['search']).'%';
            $query->whereRaw('LOWER(title) LIKE ?', [$term]);
        }

        $promotions = $query->get();

        if ($filters['state'] !== '') {
            $promotions = $promotions->filter(fn (Promotion $promotion): bool => $promotion->stateLabel() === $filters['state'])->values();
        }

        return view('admin.promotions.index', compact('promotions', 'filters'));
    }

    public function create(): View
    {
        $this->authorize('create', Promotion::class);

        $promotion = new Promotion([
            'status' => PromotionStatus::Draft,
            'starts_at' => now()->startOfHour(),
            'ends_at' => now()->addWeek()->startOfHour(),
        ]);

        return view('admin.promotions.create', compact('promotion'));
    }

    public function store(PromotionRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request);

        Promotion::query()->create($data);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promo / event berhasil dibuat.');
    }

    public function edit(Promotion $promotion): View
    {
        $this->authorize('update', $promotion);

        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(PromotionRequest $request, Promotion $promotion): RedirectResponse
    {
        $data = $this->prepareData($request, $promotion);

        $promotion->update($data);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', "Promo \"{$promotion->title}\" berhasil diperbarui.");
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        $this->authorize('delete', $promotion);

        $title = $promotion->title;
        $promotion->delete();

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', "Promo \"{$title}\" berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(PromotionRequest $request, ?Promotion $promotion = null): array
    {
        $data = $request->validated();

        $data['starts_at'] = local_time($data['starts_at']);
        $data['ends_at'] = local_time($data['ends_at']);
        $data['media_id'] = $data['media_id'] ?? null;

        if (filled($data['slug'] ?? null)) {
            $data['slug'] = $this->uniqueSlug(Str::slug($data['slug']), $promotion?->id);
        } elseif ($promotion === null) {
            $data['slug'] = $this->uniqueSlug(Str::slug($data['title']));
        } else {
            unset($data['slug']);
        }

        return $data;
    }

    private function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $base = $base !== '' ? $base : 'promo';
        $slug = $base;
        $suffix = 2;

        while (Promotion::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
