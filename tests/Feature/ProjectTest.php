<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\SopStep;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_project_page_requires_auth(): void
    {
        $response = $this->get('/projects/create');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_see_create_page(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/projects/create');
        $response->assertStatus(200);
        $response->assertSee('Create New SOP Project');
    }

    public function test_user_can_view_own_project(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id, 'status' => 'completed']);

        $response = $this->actingAs($user)->get("/projects/{$project->id}");
        $response->assertStatus(200);
        $response->assertSee($project->title);
    }

    public function test_user_cannot_view_others_project(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->get("/projects/{$project->id}");
        $response->assertStatus(403);
    }

    public function test_user_can_update_project(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->put("/projects/{$project->id}", [
            'title' => 'Updated Title',
            'description' => 'Updated description',
        ]);

        $response->assertRedirect("/projects/{$project->id}");
        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'Updated Title']);
    }

    public function test_user_can_delete_project(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->delete("/projects/{$project->id}");
        $response->assertRedirect('/dashboard');
        $this->assertSoftDeleted('projects', ['id' => $project->id]);
    }

    public function test_project_status_endpoint(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id, 'status' => 'processing']);

        $response = $this->actingAs($user)->get("/projects/{$project->id}/status");
        $response->assertJson(['status' => 'processing']);
    }

    public function test_user_can_add_step(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->postJson("/projects/{$project->id}/steps", [
            'title' => 'New Step',
            'description' => 'Step description',
            'notes' => 'Some notes',
        ]);

        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('sop_steps', ['project_id' => $project->id, 'title' => 'New Step']);
    }

    public function test_user_can_upload_video_within_limit(): void
    {
        $user = User::factory()->create(['plan' => 'free', 'videos_used_this_month' => 0]);

        $this->assertTrue($user->canUploadVideo());
    }

    public function test_user_cannot_upload_video_over_limit(): void
    {
        $user = User::factory()->create(['plan' => 'free', 'videos_used_this_month' => 10]);

        $this->assertFalse($user->canUploadVideo());
    }
}
