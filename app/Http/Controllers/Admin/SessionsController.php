<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Session;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SessionsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Session::with('user')->latest();

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('start_time', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('start_time', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('mac_address', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhere('session_id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $sessions = $query->paginate(15);

        // Calculate statistics
        $stats = [
            'total_sessions' => Session::count(),
            'active_sessions' => Session::where('status', 'active')->count(),
            'total_data_used' => Session::sum('data_used_mb'),
            'avg_session_duration' => Session::whereNotNull('end_time')->avg(DB::raw('TIMESTAMPDIFF(SECOND, start_time, end_time)')),
        ];

        return view('admin.sessions.index', compact('sessions', 'stats'));
    }

    public function show(Session $session)
    {
        $session->load('user');
        return view('admin.sessions.show', compact('session'));
    }

    public function terminate(Session $session)
    {
        if ($session->status === 'active') {
            $session->update([
                'status' => 'terminated',
                'end_time' => now(),
                'termination_reason' => 'Admin termination'
            ]);

            return back()->with('success', 'Session terminated successfully.');
        }

        return back()->with('error', 'Session is not active.');
    }

    public function analytics()
    {
        // Session analytics data
        $sessionsByHour = Session::whereDate('start_time', '>=', now()->subDays(7))
            ->selectRaw('HOUR(start_time) as hour, COUNT(*) as count')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        $sessionsByDay = Session::whereDate('start_time', '>=', now()->subDays(30))
            ->selectRaw('DATE(start_time) as date, COUNT(*) as count, SUM(data_used_mb) as data_used')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topDevices = Session::select('mac_address')
            ->selectRaw('COUNT(*) as session_count, SUM(data_used_mb) as total_data')
            ->groupBy('mac_address')
            ->orderBy('session_count', 'desc')
            ->limit(10)
            ->get();

        $dataUsageByPlan = Session::join('users', 'sessions.user_id', '=', 'users.id')
            ->join('subscriptions', 'users.id', '=', 'subscriptions.user_id')
            ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
            ->select('plans.name')
            ->selectRaw('SUM(sessions.data_used_mb) as total_data, COUNT(sessions.id) as session_count')
            ->groupBy('plans.id', 'plans.name')
            ->orderBy('total_data', 'desc')
            ->get();

        $avgSessionDuration = Session::whereNotNull('end_time')
            ->whereDate('start_time', '>=', now()->subDays(30))
            ->selectRaw('DATE(start_time) as date, AVG(TIMESTAMPDIFF(SECOND, start_time, end_time)) as avg_duration')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.sessions.analytics', compact(
            'sessionsByHour', 'sessionsByDay', 'topDevices', 'dataUsageByPlan', 'avgSessionDuration'
        ));
    }

    public function export(Request $request)
    {
        $query = Session::with('user');

        // Apply same filters as index
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('start_time', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('start_time', '<=', $request->date_to);
        }

        $sessions = $query->get();

        $filename = 'sessions_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($sessions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Session ID', 'User', 'MAC Address', 'IP Address', 'Start Time', 'End Time', 
                'Duration (seconds)', 'Data Used (MB)', 'Status', 'Termination Reason'
            ]);
            
            foreach ($sessions as $session) {
                $duration = null;
                if ($session->start_time && $session->end_time) {
                    $duration = $session->start_time->diffInSeconds($session->end_time);
                }

                fputcsv($file, [
                    $session->session_id,
                    $session->user ? $session->user->name : 'Guest',
                    $session->mac_address,
                    $session->ip_address,
                    $session->start_time ? $session->start_time->format('Y-m-d H:i:s') : '',
                    $session->end_time ? $session->end_time->format('Y-m-d H:i:s') : '',
                    $duration,
                    $session->data_used_mb,
                    $session->status,
                    $session->termination_reason,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function bulkTerminate(Request $request)
    {
        $request->validate([
            'session_ids' => 'required|array',
            'session_ids.*' => 'exists:sessions,id'
        ]);

        $terminated = Session::whereIn('id', $request->session_ids)
                            ->where('status', 'active')
                            ->update([
                                'status' => 'terminated',
                                'end_time' => now(),
                                'termination_reason' => 'Bulk admin termination'
                            ]);

        return back()->with('success', "Successfully terminated {$terminated} active sessions.");
    }
}
