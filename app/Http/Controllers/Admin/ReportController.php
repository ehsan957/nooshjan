<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\AuditService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::query()->with(['reporter', 'subject'])->when(request('status'), fn ($q) => $q->where('status', request('status')))->latest('id')->paginate(15)->withQueryString();

        return view('admin.reports', ['reports' => $reports]);
    }

    public function resolve(Request $request, Report $report)
    {
        $data = $request->validate(['note' => ['nullable', 'string', 'max:500']]);
        $report->update(['status' => $request->input('action', 'resolve') === 'dismiss' ? 'dismissed' : 'resolved', 'resolution_note' => $data['note'] ?? null, 'resolved_by' => $request->user()->id, 'resolved_at' => now()]);
        AuditService::log('report.resolved', $report, null, ['status' => $report->status]);

        return back()->with('success', 'گزارش بسته شد.');
    }
}
