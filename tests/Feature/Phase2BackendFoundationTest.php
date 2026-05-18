<?php

namespace Tests\Feature;

use App\Enums\IssuePriority;
use App\Enums\IssueStatus;
use App\Models\Issue;
use App\Models\IssueAttachment;
use App\Models\IssueCategory;
use App\Models\IssueComment;
use App\Models\IssueStatusHistory;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\IssueCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class Phase2BackendFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_require_admin_role(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk();
    }

    public function test_issue_category_and_admin_seeders_create_expected_records(): void
    {
        $this->seed([
            AdminUserSeeder::class,
            IssueCategorySeeder::class,
        ]);

        $this->assertTrue(User::where('email', 'admin@example.com')->where('role', 'admin')->exists());
        $this->assertTrue(IssueCategory::where('slug', 'login-problem')->where('is_active', true)->exists());
        $this->assertSame(6, IssueCategory::count());
    }

    public function test_issue_relationships_are_available(): void
    {
        $reporter = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $category = IssueCategory::create([
            'name' => 'System Error',
            'slug' => 'system-error',
        ]);

        $issue = Issue::create([
            'issue_no' => 'ISS-2026-999999',
            'user_id' => $reporter->id,
            'category_id' => $category->id,
            'assigned_admin_id' => $admin->id,
            'system_name' => 'Demo System',
            'title' => 'Demo issue',
            'description' => 'Demo issue description',
            'affected_module' => 'Dashboard',
            'priority' => IssuePriority::High,
            'status' => IssueStatus::Submitted,
        ]);

        IssueComment::create([
            'issue_id' => $issue->id,
            'user_id' => $reporter->id,
            'body' => 'Please review this issue.',
        ]);

        IssueAttachment::create([
            'issue_id' => $issue->id,
            'uploaded_by' => $reporter->id,
            'original_name' => 'screenshot.png',
            'file_path' => 'issues/screenshot.png',
            'mime_type' => 'image/png',
            'size' => 1200,
        ]);

        IssueStatusHistory::create([
            'issue_id' => $issue->id,
            'changed_by' => $admin->id,
            'old_status' => null,
            'new_status' => IssueStatus::Submitted->value,
        ]);

        $issue->refresh();

        $this->assertTrue($issue->user->is($reporter));
        $this->assertTrue($issue->assignedAdmin->is($admin));
        $this->assertTrue($issue->category->is($category));
        $this->assertSame(IssuePriority::High, $issue->priority);
        $this->assertSame(IssueStatus::Submitted, $issue->status);
        $this->assertCount(1, $issue->comments);
        $this->assertCount(1, $issue->attachments);
        $this->assertCount(1, $issue->statusHistories);
    }

    public function test_issue_policy_allows_owner_or_admin_and_blocks_other_users(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $category = IssueCategory::create([
            'name' => 'Report Issue',
            'slug' => 'report-issue',
        ]);

        $issue = Issue::create([
            'issue_no' => 'ISS-2026-888888',
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'system_name' => 'Demo System',
            'title' => 'Policy issue',
            'description' => 'Policy issue description',
            'priority' => IssuePriority::Medium,
            'status' => IssueStatus::Resolved,
        ]);

        $this->assertTrue(Gate::forUser($owner)->allows('view', $issue));
        $this->assertTrue(Gate::forUser($admin)->allows('view', $issue));
        $this->assertFalse(Gate::forUser($otherUser)->allows('view', $issue));
        $this->assertTrue(Gate::forUser($owner)->allows('close', $issue));
        $this->assertTrue(Gate::forUser($admin)->allows('changeStatus', $issue));
        $this->assertFalse(Gate::forUser($owner)->allows('changeStatus', $issue));
    }
}
