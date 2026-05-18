<?php

namespace App\Http\Controllers\User;

use App\Enums\IssueStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $issues = $user->issues()->with('category');

        return view('dashboard', [
            'recentIssues' => (clone $issues)->latest()->limit(10)->get(),
            'totalCount' => (clone $issues)->count(),
            'openCount' => (clone $issues)
                ->whereIn('status', [
                    IssueStatus::Submitted,
                    IssueStatus::Reviewing,
                    IssueStatus::NeedInfo,
                    IssueStatus::InProgress,
                ])
                ->count(),
            'resolvedCount' => (clone $issues)->where('status', IssueStatus::Resolved)->count(),
            'closedCount' => (clone $issues)->where('status', IssueStatus::Closed)->count(),
            'readyIssue' => (clone $issues)
                ->where('status', IssueStatus::Resolved)
                ->latest('resolved_at')
                ->first(),
        ]);
    }
}
