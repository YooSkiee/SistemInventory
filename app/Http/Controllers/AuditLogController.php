<?php

namespace App\Http\Controllers;

use App\Models\{AuditLog, User};
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user')->latest();

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        $logs = $query->paginate(10)->withQueryString();
        $users = User::orderBy('name')->get();
        $modules = AuditLog::select('module')->distinct()->pluck('module');

        $selectedLog = $request->filled('log_id')
            ? AuditLog::with('user')->find($request->log_id)
            : $logs->first();

        return view('audit-logs.index', compact('logs', 'users', 'modules', 'selectedLog'));
    }
}