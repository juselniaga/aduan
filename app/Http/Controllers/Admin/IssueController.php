<?php

namespace App\Http\Controllers\Admin;

use App\Enums\IssuePriority;
use App\Enums\IssueStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignIssueRequest;
use App\Http\Requests\UpdateIssuePriorityRequest;
use App\Http\Requests\UpdateIssueStatusRequest;
use App\Models\Issue;
use App\Models\User;
use App\Services\IssueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class IssueController extends Controller
{
    public function index(Request $request): View
    {
        $issues = Issue::query()
            ->with(['user', 'assignedAdmin'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('priority'), fn ($query) => $query->where('priority', $request->string('priority')->toString()))
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($query) use ($search): void {
                    $query->where('issue_no', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.issues.index', [
            'issues' => $issues,
            'statuses' => IssueStatus::cases(),
            'priorities' => IssuePriority::cases(),
        ]);
    }

    public function show(Issue $issue): View
    {
        Gate::authorize('view', $issue);

        return view('admin.issues.show', [
            'issue' => $issue->load(['user', 'category', 'assignedAdmin', 'statusHistories.changedBy']),
            'admins' => User::query()->where('role', 'admin')->orderBy('name')->get(),
            'statuses' => IssueStatus::cases(),
            'priorities' => IssuePriority::cases(),
        ]);
    }

    public function updateStatus(UpdateIssueStatusRequest $request, Issue $issue, IssueService $issues): RedirectResponse
    {
        Gate::authorize('changeStatus', $issue);

        $data = $request->validated();
        $issues->updateStatus($issue, $request->user(), IssueStatus::from($data['status']), $data['note'] ?? null);

        return back()->with('status', 'Issue status updated.');
    }

    public function assign(AssignIssueRequest $request, Issue $issue, IssueService $issues): RedirectResponse
    {
        Gate::authorize('update', $issue);

        $issues->assign($issue, $request->user(), $request->validated('assigned_admin_id'));

        return back()->with('status', 'Issue assignment updated.');
    }

    public function updatePriority(UpdateIssuePriorityRequest $request, Issue $issue, IssueService $issues): RedirectResponse
    {
        Gate::authorize('update', $issue);

        $issues->updatePriority($issue, $request->user(), IssuePriority::from($request->validated('priority')));

        return back()->with('status', 'Issue priority updated.');
    }
}
