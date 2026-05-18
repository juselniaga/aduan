<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIssueRequest;
use App\Models\Issue;
use App\Models\IssueCategory;
use App\Services\IssueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class IssueController extends Controller
{
    public function index(Request $request): View
    {
        $issues = $request->user()
            ->issues()
            ->with('category')
            ->latest()
            ->get();

        return view('issues.index', ['issues' => $issues]);
    }

    public function create(): View
    {
        return view('issues.create', [
            'categories' => IssueCategory::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(StoreIssueRequest $request, IssueService $issues): RedirectResponse
    {
        $issue = $issues->createIssue($request->user(), $request->validated());

        return redirect()
            ->route('issues.show', $issue)
            ->with('status', "Issue {$issue->issue_no} submitted.");
    }

    public function show(Issue $issue): View
    {
        Gate::authorize('view', $issue);

        return view('issues.show', [
            'issue' => $issue->load(['category', 'assignedAdmin', 'comments.user', 'attachments', 'statusHistories.changedBy']),
        ]);
    }

    public function closeForm(Issue $issue): View
    {
        Gate::authorize('close', $issue);

        return view('issues.close', [
            'issue' => $issue->load(['category', 'assignedAdmin']),
        ]);
    }

    public function close(Request $request, Issue $issue, IssueService $issues): RedirectResponse
    {
        Gate::authorize('close', $issue);

        $data = $request->validate([
            'closing_feedback' => ['nullable', 'string', 'max:1000'],
        ]);

        $issues->close($issue, $request->user(), $data['closing_feedback'] ?? null);

        return redirect()
            ->route('issues.show', $issue)
            ->with('status', 'Issue closed.');
    }
}
