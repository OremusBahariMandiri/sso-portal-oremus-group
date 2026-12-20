<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'search' => 'nullable|string|max:255',
            'activity' => ['nullable', Rule::in(array_keys(ActivityLog::LABELS))],
            'application_id' => 'nullable|integer',
            'from' => 'nullable|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d',
        ]);

        // Tanggal diisi dalam waktu setempat, sedangkan database menyimpan UTC
        $day = fn (string $date) => Carbon::createFromFormat('!Y-m-d', $date, config('sso.display_timezone'));

        $logs = ActivityLog::query()
            ->when($filter['search'] ?? null, fn ($q, $search) => $q->where(fn ($q2) => $q2
                ->where('nrk', 'like', "%{$search}%")
                ->orWhere('user_name', 'like', "%{$search}%")))
            ->when($filter['activity'] ?? null, fn ($q, $activity) => $q->where('activity', $activity))
            ->when($filter['application_id'] ?? null, fn ($q, $id) => $q->where('application_id', $id))
            ->when($filter['from'] ?? null, fn ($q, $date) => $q->where('created_at', '>=', $day($date)->utc()))
            ->when($filter['to'] ?? null, fn ($q, $date) => $q->where('created_at', '<', $day($date)->addDay()->utc()))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('activity-logs.index', [
            'logs' => $logs,
            'applications' => Application::orderBy('name')->get(['id', 'name']),
        ]);
    }
}
