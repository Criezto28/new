<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function logAktivitas()
{
    $logs = ActivityLog::with('user')->latest()->paginate(20);
    return view('admin.log_aktivitas', compact('logs'));
}
}
