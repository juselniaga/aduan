<?php

namespace Tests\Feature;

use App\Models\IssueCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlashPopupTest extends TestCase
{
    use RefreshDatabase;

    public function test_issue_create_validation_redirects_back_and_shows_popup_error(): void
    {
        $user = User::factory()->create();
        IssueCategory::create(['name' => 'Report Issue', 'slug' => 'report-issue']);

        $this->actingAs($user)
            ->from(route('issues.create'))
            ->post(route('issues.store'), [])
            ->assertRedirect(route('issues.create'))
            ->assertSessionHasErrors(['title', 'system_name', 'category_id', 'priority', 'description']);

        $this->actingAs($user)
            ->followingRedirects()
            ->from(route('issues.create'))
            ->post(route('issues.store'), [])
            ->assertOk()
            ->assertSee('Please check your input')
            ->assertSee('The title field is required.');
    }
}
