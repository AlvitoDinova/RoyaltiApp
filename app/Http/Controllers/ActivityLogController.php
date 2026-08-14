<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of activity logs with search, filter, and pagination.
     */
    public function index(Request $request): View
    {
        $logs = ActivityLog::with('user')
            ->search($request->input('search'))
            ->filter($request->only(['module', 'action', 'date_start', 'date_end']))
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $modules = ['Composer', 'Asset', 'Contract', 'Invoice', 'Royalty', 'Auth'];
        $actions = ['Create', 'Update', 'Delete', 'Restore', 'Export PDF', 'Download PDF', 'Login', 'Logout'];

        return view('activity_logs.index', compact('logs', 'modules', 'actions'));
    }

    /**
     * Display the specified activity log detail.
     */
    public function show(ActivityLog $activityLog): View
    {
        $activityLog->load('user');
        return view('activity_logs.show', compact('activityLog'));
    }
}
