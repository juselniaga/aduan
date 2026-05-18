<?php

namespace Tests\Feature;

use App\Enums\IssuePriority;
use App\Enums\IssueStatus;
use App\Models\Issue;
use App\Models\IssueCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase2IssueWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_issue_with_generated_number_and_initial_history(): void
    {
        $user = User::factory()->create();
        $category = IssueCategory::create([
            'name' => 'Report Issue',
            'slug' => 'report-issue',
        ]);

        $response = $this->actingAs($user)->post('/issues', [
            'title' => 'Cannot export monthly report',
            'system_name' => 'Finance Portal',
            'category_id' => $category->id,
            'priority' => IssuePriority::High->value,
            'affected_module' => 'Reports',
            'description' => 'Export returns without downloading the PDF.',
            'expected_result' => 'PDF should download.',
            'actual_result' => 'No file is downloaded.',
        ]);

        $issue = Issue::firstOrFail();

        $response->assertRedirect(route('issues.show', $issue));
        $this->assertMatchesRegularExpression('/^ISS-\d{4}-000001$/', $issue->issue_no);
        $this->assertTrue($issue->user->is($user));
        $this->assertSame(IssueStatus::Submitted, $issue->status);
        $this->assertSame(IssuePriority::High, $issue->priority);
        $this->assertDatabaseHas('issue_status_histories', [
            'issue_id' => $issue->id,
            'changed_by' => $user->id,
            'old_status' => null,
            'new_status' => IssueStatus::Submitted->value,
        ]);
    }

    public function test_user_sees_only_own_issues(): void
    {
        [$owner, $otherUser] = User::factory()->count(2)->create();
        $category = IssueCategory::create(['name' => 'System Error', 'slug' => 'system-error']);

        $ownIssue = $this->issueFor($owner, $category, ['title' => 'Visible issue']);
        $otherIssue = $this->issueFor($otherUser, $category, ['title' => 'Hidden issue']);

        $this->actingAs($owner)
            ->get('/issues')
            ->assertOk()
            ->assertSee($ownIssue->title)
            ->assertDontSee($otherIssue->title);
    }

    public function test_user_cannot_view_another_users_issue(): void
    {
        [$owner, $otherUser] = User::factory()->count(2)->create();
        $category = IssueCategory::create(['name' => 'System Error', 'slug' => 'system-error']);
        $issue = $this->issueFor($owner, $category);

        $this->actingAs($otherUser)
            ->get(route('issues.show', $issue))
            ->assertForbidden();
    }

    public function test_admin_can_view_all_issues(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->create();
        $category = IssueCategory::create(['name' => 'Login Problem', 'slug' => 'login-problem']);
        $issue = $this->issueFor($reporter, $category, ['title' => 'Admin visible issue']);

        $this->actingAs($admin)
            ->get(route('admin.issues.index'))
            ->assertOk()
            ->assertSee($issue->title);
    }

    public function test_admin_can_assign_issue(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->create();
        $category = IssueCategory::create(['name' => 'Data Correction', 'slug' => 'data-correction']);
        $issue = $this->issueFor($reporter, $category);

        $this->actingAs($admin)
            ->patch(route('admin.issues.assign', $issue), [
                'assigned_admin_id' => $admin->id,
            ])
            ->assertRedirect();

        $this->assertTrue($issue->refresh()->assignedAdmin->is($admin));
        $this->assertDatabaseHas('issue_status_histories', [
            'issue_id' => $issue->id,
            'changed_by' => $admin->id,
            'note' => 'Issue assigned.',
        ]);
    }

    public function test_admin_can_update_status_and_resolved_timestamp(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->create();
        $category = IssueCategory::create(['name' => 'Performance Problem', 'slug' => 'performance-problem']);
        $issue = $this->issueFor($reporter, $category);

        $this->actingAs($admin)
            ->patch(route('admin.issues.status', $issue), [
                'status' => IssueStatus::Resolved->value,
                'note' => 'Fix deployed.',
            ])
            ->assertRedirect();

        $issue->refresh();

        $this->assertSame(IssueStatus::Resolved, $issue->status);
        $this->assertNotNull($issue->resolved_at);
        $this->assertDatabaseHas('issue_status_histories', [
            'issue_id' => $issue->id,
            'old_status' => IssueStatus::Submitted->value,
            'new_status' => IssueStatus::Resolved->value,
            'note' => 'Fix deployed.',
        ]);
    }

    public function test_user_can_close_resolved_issue(): void
    {
        $user = User::factory()->create();
        $category = IssueCategory::create(['name' => 'Other', 'slug' => 'other']);
        $issue = $this->issueFor($user, $category, [
            'status' => IssueStatus::Resolved,
            'resolved_at' => now(),
        ]);

        $this->actingAs($user)
            ->patch(route('issues.close', $issue), [
                'closing_feedback' => 'Looks good now.',
            ])
            ->assertRedirect(route('issues.show', $issue));

        $issue->refresh();

        $this->assertSame(IssueStatus::Closed, $issue->status);
        $this->assertNotNull($issue->closed_at);
        $this->assertDatabaseHas('issue_status_histories', [
            'issue_id' => $issue->id,
            'old_status' => IssueStatus::Resolved->value,
            'new_status' => IssueStatus::Closed->value,
            'note' => 'Looks good now.',
        ]);
    }

    public function test_user_cannot_close_unresolved_issue(): void
    {
        $user = User::factory()->create();
        $category = IssueCategory::create(['name' => 'Other', 'slug' => 'other']);
        $issue = $this->issueFor($user, $category, ['status' => IssueStatus::Submitted]);

        $this->actingAs($user)
            ->patch(route('issues.close', $issue))
            ->assertForbidden();

        $this->assertSame(IssueStatus::Submitted, $issue->refresh()->status);
    }

    private function issueFor(User $user, IssueCategory $category, array $overrides = []): Issue
    {
        return Issue::create(array_merge([
            'issue_no' => 'ISS-2026-'.str_pad((string) (Issue::count() + 1), 6, '0', STR_PAD_LEFT),
            'user_id' => $user->id,
            'category_id' => $category->id,
            'system_name' => 'Demo System',
            'title' => 'Demo issue',
            'description' => 'Demo issue description',
            'priority' => IssuePriority::Medium,
            'status' => IssueStatus::Submitted,
        ], $overrides));
    }
}
