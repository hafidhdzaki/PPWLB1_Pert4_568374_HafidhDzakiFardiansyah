<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_static_pages_load_successfully(): void
    {
        $this->get('/about')->assertOk();
        $this->get('/education')->assertOk();
    }

    public function test_projects_page_lists_published_and_hides_draft(): void
    {
        Project::factory()->create(['title' => 'Project Terbit Uji', 'status' => 'published']);
        Project::factory()->create(['title' => 'Project Draft Rahasia', 'status' => 'draft']);

        $this->get('/projects')
            ->assertOk()
            ->assertSee('Project Terbit Uji')
            ->assertDontSee('Project Draft Rahasia');
    }

    public function test_project_detail_opens_by_slug(): void
    {
        $project = Project::factory()->create(['title' => 'Project Detail Uji']);

        $this->get('/projects/' . $project->slug)
            ->assertOk()
            ->assertSee('Project Detail Uji');
    }

    public function test_unknown_project_slug_returns_404(): void
    {
        $this->get('/projects/slug-yang-tidak-ada')->assertNotFound();
    }
}