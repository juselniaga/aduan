<?php

namespace App\Services;

use App\Enums\IssuePriority;
use App\Enums\IssueStatus;
use App\Models\Issue;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class IssueService
{
    public function createIssue(User $reporter, array $data): Issue
    {
        return DB::transaction(function () use ($reporter, $data): Issue {
            $issue = Issue::create([
                'issue_no' => $this->generateIssueNumber(),
                'user_id' => $reporter->id,
                'category_id' => $data['category_id'],
                'system_name' => $data['system_name'],
                'title' => $data['title'],
                'description' => $data['description'],
                'affected_module' => $data['affected_module'] ?? null,
                'priority' => $data['priority'],
                'status' => IssueStatus::Submitted,
                'expected_result' => $data['expected_result'] ?? null,
                'actual_result' => $data['actual_result'] ?? null,
            ]);

            $issue->statusHistories()->create([
                'changed_by' => $reporter->id,
                'old_status' => null,
                'new_status' => IssueStatus::Submitted->value,
                'note' => 'Issue submitted.',
            ]);

            return $issue;
        });
    }

    public function updateStatus(Issue $issue, User $actor, IssueStatus $status, ?string $note = null): Issue
    {
        return DB::transaction(function () use ($issue, $actor, $status, $note): Issue {
            $oldStatus = $issue->status;

            $issue->forceFill([
                'status' => $status,
                'resolved_at' => $status === IssueStatus::Resolved ? now() : $issue->resolved_at,
                'closed_at' => $status === IssueStatus::Closed ? now() : $issue->closed_at,
            ])->save();

            if ($oldStatus !== $status) {
                $issue->statusHistories()->create([
                    'changed_by' => $actor->id,
                    'old_status' => $oldStatus?->value,
                    'new_status' => $status->value,
                    'note' => $note,
                ]);
            }

            return $issue->refresh();
        });
    }

    public function assign(Issue $issue, User $actor, ?int $adminId): Issue
    {
        return DB::transaction(function () use ($issue, $actor, $adminId): Issue {
            $oldAdminId = $issue->assigned_admin_id;

            $issue->forceFill(['assigned_admin_id' => $adminId])->save();

            if ($oldAdminId !== $adminId) {
                $issue->statusHistories()->create([
                    'changed_by' => $actor->id,
                    'old_status' => $issue->status->value,
                    'new_status' => $issue->status->value,
                    'note' => $adminId ? 'Issue assigned.' : 'Issue unassigned.',
                ]);
            }

            return $issue->refresh();
        });
    }

    public function updatePriority(Issue $issue, User $actor, IssuePriority $priority): Issue
    {
        return DB::transaction(function () use ($issue, $actor, $priority): Issue {
            $oldPriority = $issue->priority;

            $issue->forceFill(['priority' => $priority])->save();

            if ($oldPriority !== $priority) {
                $issue->statusHistories()->create([
                    'changed_by' => $actor->id,
                    'old_status' => $issue->status->value,
                    'new_status' => $issue->status->value,
                    'note' => "Priority changed from {$oldPriority->value} to {$priority->value}.",
                ]);
            }

            return $issue->refresh();
        });
    }

    public function close(Issue $issue, User $actor, ?string $feedback = null): Issue
    {
        return DB::transaction(function () use ($issue, $actor, $feedback): Issue {
            $oldStatus = $issue->status;

            $issue->forceFill([
                'status' => IssueStatus::Closed,
                'closed_at' => now(),
            ])->save();

            $issue->statusHistories()->create([
                'changed_by' => $actor->id,
                'old_status' => $oldStatus->value,
                'new_status' => IssueStatus::Closed->value,
                'note' => $feedback ?: 'Reporter confirmed issue is resolved.',
            ]);

            return $issue->refresh();
        });
    }

    private function generateIssueNumber(): string
    {
        $year = now()->format('Y');
        $latest = Issue::query()
            ->where('issue_no', 'like', "ISS-{$year}-%")
            ->orderByDesc('issue_no')
            ->value('issue_no');

        $next = $latest ? ((int) str($latest)->afterLast('-')->toString()) + 1 : 1;

        return sprintf('ISS-%s-%06d', $year, $next);
    }
}
