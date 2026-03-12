<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::paginate(15);
        return view('activity-logs.index', compact('logs'));
    }

    public function show(string $id)
    {
        return view('activity-logs.show');
    }
}
