<?php

namespace App\Http\Controllers\Admin;

use App\Enums\IssuePriority;
use App\Enums\IssueStatus;
use App\Http\Controllers\Controller;
use App\Models\Issue;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $issues = Issue::query()
            ->with(['user', 'assignedAdmin'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'issues' => $issues,
            'submittedCount' => Issue::where('status', IssueStatus::Submitted)->count(),
            'inProgressCount' => Issue::where('status', IssueStatus::InProgress)->count(),
            'needInfoCount' => Issue::where('status', IssueStatus::NeedInfo)->count(),
            'resolvedCount' => Issue::where('status', IssueStatus::Resolved)->count(),
            'criticalCount' => Issue::where('priority', IssuePriority::Critical)->count(),
        ]);
    }
}
