<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function index()
    {
        $logs = AuditLog::query()->with('actor')->when(request('q'), fn ($q) => $q->where('action', 'like', '%'.request('q').'%'))->latest('id')->paginate(25)->withQueryString();

        return view('admin.audits', ['logs' => $logs]);
    }
}
