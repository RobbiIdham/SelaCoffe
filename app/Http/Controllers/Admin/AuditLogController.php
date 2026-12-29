<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', AuditLog::class);

        $filters = [
            'action' => (string) $request->query('action', ''),
            'target' => (string) $request->query('target', ''),
            'actor' => (string) $request->query('actor', ''),
            'search' => trim((string) $request->query('search', '')),
        ];

        $query = AuditLog::query()->with('actor')->orderByDesc('id');

        if ($filters['action'] !== '') {
            $query->where('action', $filters['action']);
        }

        if ($filters['target'] !== '') {
            $query->where('target_type', $filters['target']);
        }

        if ($filters['actor'] !== '') {
            $filters['actor'] === 'system'
                ? $query->whereNull('actor_id')
                : $query->where('actor_id', $filters['actor']);
        }

        if ($filters['search'] !== '') {
            $term = '%'.mb_strtolower($filters['search']).'%';
            $query->where(function ($sub) use ($term): void {
                $sub->whereRaw('LOWER(target_type) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(action) LIKE ?', [$term])
                    ->orWhereRaw('CAST(before_data AS TEXT) LIKE ?', [$term])
                    ->orWhereRaw('CAST(after_data AS TEXT) LIKE ?', [$term]);
            });
        }

        $logs = $query->paginate(15)->withQueryString();

        $actions = ['create', 'update', 'status_change', 'soft_delete', 'restore', 'hard_delete'];
        $targets = AuditLog::query()->distinct()->orderBy('target_type')->pluck('target_type')->all();
        $actors = User::query()->whereIn('id', AuditLog::query()->whereNotNull('actor_id')->select('actor_id'))->orderBy('name')->get();

        return view('admin.audit-logs.index', compact('logs', 'filters', 'actions', 'targets', 'actors'));
    }
}
