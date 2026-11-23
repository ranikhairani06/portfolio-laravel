<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProjectAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_only_see_published_projects_and_public_controls(): void
    {
        $publishedProject = $this->createProject('Published Portfolio', 'published');
        $draftProject = $this->createProject('Draft Portfolio', 'draft');

        $response = $this->get(route('projects.index'));

        $response->assertOk()
            ->assertSee($publishedProject->title)
            ->assertSee(route('projects.show', $publishedProject->slug), false)
            ->assertDontSee($draftProject->title)
            ->assertDontSee('name="status"', false)
            ->assertDontSee('Edit Project')
            ->assertDontSee('Tambah Project')
            ->assertDontSee('Trash');
    }

    public function test_guests_can_open_published_projects_by_slug_but_not_drafts(): void
    {
        $publishedProject = $this->createProject('Published Detail', 'published');
        $draftProject = $this->createProject('Draft Detail', 'draft');

        $this->get(route('projects.show', $publishedProject->slug))
            ->assertOk()
            ->assertSee($publishedProject->title)
            ->assertDontSee('Edit Project')
            ->assertDontSee('Hapus Project');

        $this->get(route('projects.show', $draftProject->slug))
            ->assertNotFound();
    }

    public function test_authenticated_users_only_see_published_projects_and_cannot_open_drafts(): void
    {
        $user = User::factory()->create();
        $publishedProject = $this->createProject('User Published Project', 'published');
        $draftProject = $this->createProject('User Draft Project', 'draft');

        $response = $this->actingAs($user)->get(route('projects.index', ['status' => 'draft']));

        $response->assertOk()
            ->assertSee($publishedProject->title)
            ->assertDontSee($draftProject->title)
            ->assertDontSee('name="status"', false)
            ->assertDontSee('Edit Project')
            ->assertDontSee('Tambah Project')
            ->assertDontSee('Trash');

        $this->get(route('projects.show', $draftProject->slug))
            ->assertNotFound();
    }

    public function test_admins_see_and_open_draft_projects_and_can_filter_by_status(): void
    {
        $admin = $this->createAdmin();
        $publishedProject = $this->createProject('Admin Published Project', 'published');
        $draftProject = $this->createProject('Admin Draft Project', 'draft');

        $response = $this->actingAs($admin)->get(route('projects.index'));

        $response->assertOk()
            ->assertSee($publishedProject->title)
            ->assertSee($draftProject->title)
            ->assertSee('name="status"', false)
            ->assertSee('Edit Project')
            ->assertSee('Tambah Project')
            ->assertSee('Trash');

        $this->get(route('projects.show', $draftProject->slug))
            ->assertOk()
            ->assertSee($draftProject->title)
            ->assertSee('Edit Project')
            ->assertSee('Hapus Project');

        $this->get(route('projects.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee($draftProject->title)
            ->assertDontSee($publishedProject->title);
    }

    public function test_regular_users_are_forbidden_from_project_gallery_trash_and_skill_management(): void
    {
        $user = User::factory()->create();
        $project = $this->createProject('Protected Project', 'published');
        $imageId = DB::table('project_images')->insertGetId([
            'project_id' => $project->id,
            'image' => 'projects/gallery/example.png',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user);

        $protectedRequests = [
            ['GET', route('projects.create', absolute: false)],
            ['GET', route('projects.trash', absolute: false)],
            ['GET', route('projects.edit', $project->id, absolute: false)],
            ['POST', route('projects.store', absolute: false)],
            ['PUT', route('projects.update', $project->id, absolute: false)],
            ['DELETE', route('projects.destroy', $project->id, absolute: false)],
            ['PATCH', route('projects.restore', $project->id, absolute: false)],
            ['DELETE', route('projects.forceDelete', $project->id, absolute: false)],
            ['POST', route('projects.gallery.store', $project->id, absolute: false)],
            ['PUT', route('projects.gallery.update', [$project->id, $imageId], absolute: false)],
            ['DELETE', route('projects.gallery.destroy', [$project->id, $imageId], absolute: false)],
            ['GET', '/skills/1/edit'],
            ['PUT', '/skills/1'],
            ['GET', route('projects.dashboard', absolute: false)],
        ];

        foreach ($protectedRequests as [$method, $uri]) {
            $this->call($method, $uri)->assertForbidden();
        }
    }

    public function test_admins_can_open_project_management_pages(): void
    {
        $admin = $this->createAdmin();
        $project = $this->createProject('Editable Project', 'published');

        $this->actingAs($admin)->get(route('projects.create'))
            ->assertOk();

        $this->get(route('projects.edit', $project->id))
            ->assertOk();
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    private function createProject(string $title, string $status): Project
    {
        return Project::query()->create([
            'title' => $title,
            'slug' => str($title)->slug()->toString(),
            'description' => $title.' description for access testing.',
            'status' => $status,
        ]);
    }
}
