<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiPortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_api_returns_published_projects_with_consistent_resource_shape(): void
    {
        $category = Category::query()->create(['name' => 'Portfolio', 'slug' => 'portfolio']);
        $project = $this->createProject($category, 'Published Site', 'published-site');
        $this->createProject($category, 'Draft Site', 'draft-site', 'draft');

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonPath('data.0.id', $project->id)
            ->assertJsonPath('data.0.title', 'Published Site')
            ->assertJsonPath('data.0.slug', 'published-site')
            ->assertJsonPath('data.0.category', 'Portfolio')
            ->assertJsonStructure(['data' => [['id', 'title', 'slug', 'short_description', 'description', 'thumbnail', 'status', 'project_date', 'category', 'technologies']]]);
    }

    public function test_project_detail_uses_slug_and_unknown_slug_returns_json_404(): void
    {
        $category = Category::query()->create(['name' => 'Portfolio', 'slug' => 'portfolio']);
        $project = $this->createProject($category, 'Published Site', 'published-site');

        $this->getJson('/api/projects/'.$project->slug)
            ->assertOk()
            ->assertJsonPath('data.slug', 'published-site');

        $this->getJson('/api/projects/missing-project')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    public function test_project_api_supports_search_and_category_filter(): void
    {
        $portfolio = Category::query()->create(['name' => 'Portfolio', 'slug' => 'portfolio']);
        $school = Category::query()->create(['name' => 'School', 'slug' => 'school']);
        $matching = $this->createProject($portfolio, 'Portfolio Website', 'portfolio-website');
        $this->createProject($school, 'School Portal', 'school-portal');
        $this->createProject($portfolio, 'Other Project', 'other-project');

        $this->getJson('/api/projects?search=Website&category=portfolio')
            ->assertOk()
            ->assertJsonPath('data.0.id', $matching->id)
            ->assertJsonCount(1, 'data');
    }

    public function test_categories_api_includes_project_count_and_resource_shape(): void
    {
        $portfolio = Category::query()->create(['name' => 'Portfolio', 'slug' => 'portfolio']);
        $school = Category::query()->create(['name' => 'School', 'slug' => 'school']);
        $this->createProject($portfolio, 'One', 'one');
        $this->createProject($portfolio, 'Two', 'two');
        $this->createProject($school, 'Three', 'three');

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'portfolio')
            ->assertJsonPath('data.0.projects_count', 2)
            ->assertJsonPath('data.1.projects_count', 1)
            ->assertJsonStructure(['data' => [['id', 'name', 'slug', 'projects_count']]]);
    }

    public function test_portfolio_api_rate_limit_returns_429_and_rate_limit_headers(): void
    {
        for ($request = 0; $request < 60; $request++) {
            $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])
                ->getJson('/api/projects')
                ->assertOk();
        }

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])
            ->getJson('/api/projects')
            ->assertTooManyRequests()
            ->assertHeader('X-RateLimit-Limit', '60')
            ->assertHeader('X-RateLimit-Remaining', '0')
            ->assertHeader('Retry-After');
    }

    private function createProject(Category $category, string $title, string $slug, string $status = 'published'): Project
    {
        return Project::query()->create([
            'title' => $title,
            'slug' => $slug,
            'short_description' => $title.' summary',
            'description' => $title.' description',
            'status' => $status,
            'category_id' => $category->id,
        ]);
    }
}
