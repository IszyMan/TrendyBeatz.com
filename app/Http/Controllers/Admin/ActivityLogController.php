<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:191'],
            'user_id' => ['nullable', 'integer', 'min:1'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $search = trim((string) ($filters['search'] ?? ''));
        $selectedUser = $filters['user_id'] ?? null;
        $selectedDate = $filters['date'] ?? null;

        $query = DB::table('activity_logs as log')
            ->leftJoin('users as user', 'user.id', '=', 'log.user_id')
            ->when($selectedUser, function ($query) use ($selectedUser) {
                $query->where('log.user_id', $selectedUser);
            })
            ->when($selectedDate, function ($query) use ($selectedDate) {
                $query->whereDate('log.created_at', $selectedDate);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('log.activity', 'like', "%{$search}%")
                        ->orWhere('log.description', 'like', "%{$search}%")
                        ->orWhere('user.name', 'like', "%{$search}%")
                        ->orWhere('user.username', 'like', "%{$search}%");
                });
            });

        // Activity summary for all matching records.
        $summary = (clone $query)
            ->select('log.activity')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('log.activity')
            ->orderBy('log.activity')
            ->get();

        $totalActivities = $summary->sum('total');

        // Detailed activity logs.
        $logs = (clone $query)
            ->select(
                'log.*',
                'user.name as actor_name',
                'user.username as actor_username'
            )
            ->orderByDesc('log.id')
            ->paginate(30)
            ->withQueryString();

        $users = DB::table('users')
            ->select('id', 'name', 'username')
            ->orderBy('name')
            ->get();

        return view('admin.activity-logs.index', compact(
            'logs',
            'users',
            'search',
            'selectedUser',
            'selectedDate',
            'summary',
            'totalActivities'
        ));
    }
}