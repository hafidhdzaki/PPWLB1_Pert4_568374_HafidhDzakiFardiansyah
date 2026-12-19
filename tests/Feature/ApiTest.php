<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_endpoint_returns_json_list(): void
    {
        Project::factory()->count(2)->create(['status' => 'published']);

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => ['title', 'slug']]]);
            // Catatan: ganti 'title' menjadi 'name' jika ProjectResource milikmu memetakannya ke 'name'
    }

    public function test_project_detail_endpoint_finds_by_slug(): void
    {
        $project = Project::factory()->create(['status' => 'published']);

        $this->getJson('/api/projects/' . $project->slug)
            ->assertOk()
            ->assertJsonPath('data.slug', $project->slug);
    }

    public function test_categories_endpoint_counts_only_published_projects(): void
    {
        $category = Category::factory()->create();
        Project::factory()->create(['category_id' => $category->id, 'status' => 'published']);
        Project::factory()->create(['category_id' => $category->id, 'status' => 'draft']);

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => ['id', 'slug', 'projects_count']]])
            ->assertJsonPath('data.0.projects_count', 1);
    }
}