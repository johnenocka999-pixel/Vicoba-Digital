<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user')->latest();
        if ($request->filled('action_type')) {
            $query->where('action_type', $request->action_type);
        }
        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        $auditLogs = $query->paginate(15);
        $actionTypes = AuditLog::select('action_type')->distinct()->pluck('action_type');
        $modelTypes = AuditLog::select('model_type')->distinct()->pluck('model_type');

        return view('audit.index', compact('auditLogs', 'actionTypes', 'modelTypes'));
    }

    public function show(AuditLog $auditLog)
    {
        $auditLog->load('user');

        return view('audit.show', compact('auditLog'));
    }

    public function exportCsv(Request $request)
    {
        $query = AuditLog::with('user')->latest();
        if ($request->filled('action_type')) {
            $query->where('action_type', $request->action_type);
        }
        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        $logs = $query->get();
        $csv = "Date,User,Action,Model,Description,IP Address\n";
        foreach ($logs as $log) {
            $userName = $log->user?->name ?? 'System';
            $csv .= "\"{$log->created_at->format('d M Y H:i')}\",\"{$this->sanitizeCsv($userName)}\",\"{$this->sanitizeCsv($log->action_type)}\",\"{$log->model_type}#{$log->model_id}\",\"{$this->sanitizeCsv($log->description)}\",{$this->sanitizeCsv($log->ip_address ?? '')}\n";
        }

        return response($csv, 200)->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="audit-logs.csv"');
    }

    private function sanitizeCsv(string $value): string
    {
        $value = str_replace('"', '""', $value);
        if (in_array(substr($value, 0, 1), ['=', '+', '-', '@', "\t", "\r"])) {
            $value = "\t".$value;
        }

        return $value;
    }
}
