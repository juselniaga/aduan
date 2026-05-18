<?php

namespace Tests\Feature;

use App\Enums\IssuePriority;
use App\Enums\IssueStatus;
use App\Models\Issue;
use App\Models\IssueCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_current_users_database_issues(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = IssueCategory::create(['name' => 'Report Issue', 'slug' => 'report-issue']);

        $this->issueFor($user, $category, 'ISS-2026-000001', 'Open issue', IssueStatus::Submitted);
        $this->issueFor($user, $category, 'ISS-2026-000002', 'Ready issue', IssueStatus::Resolved);
        $this->issueFor($user, $category, 'ISS-2026-000003', 'Closed issue', IssueStatus::Closed);
        $this->issueFor($otherUser, $category, 'ISS-2026-000004', 'Other user issue', IssueStatus::Submitted);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Open issue')
            ->assertSee('Ready issue')
            ->assertSee('Closed issue')
            ->assertDontSee('Other user issue')
            ->assertSeeInOrder(['Total', '3', 'Open', '1', 'Ready', '1', 'Closed', '1']);
    }

    private function issueFor(User $user, IssueCategory $category, string $number, string $title, IssueStatus $status): Issue
    {
        return Issue::create([
            'issue_no' => $number,
            'user_id' => $user->id,
            'category_id' => $category->id,
            'system_name' => 'Demo System',
            'title' => $title,
            'description' => 'Demo issue description',
            'priority' => IssuePriority::Medium,
            'status' => $status,
            'resolved_at' => $status === IssueStatus::Resolved ? now() : null,
            'closed_at' => $status === IssueStatus::Closed ? now() : null,
        ]);
    }
}
