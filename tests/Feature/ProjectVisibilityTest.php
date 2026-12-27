<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Project;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_project_is_visible(): void
    {
        Project::create(['title' => 'Publicado', 'slug' => 'publicado', 'status' => 'published']);

        $this->get('/proyectos/publicado')->assertOk();
    }

    public function test_draft_project_is_not_reachable_by_slug(): void
    {
        Project::create(['title' => 'Borrador', 'slug' => 'borrador', 'status' => 'draft']);

        $this->get('/proyectos/borrador')->assertNotFound();
    }

    public function test_seeder_is_idempotent_and_updates_existing_rows(): void
    {
        $this->seed(DatabaseSeeder::class);
        $count = Project::count();

        $project = Project::firstOrFail();
        $originalTitle = $project->title;
        $project->update(['title' => 'Editado a mano']);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($count, Project::count());
        $this->assertSame($originalTitle, $project->fresh()->title);
    }

    public function test_seeded_projects_show_their_stack_as_badges(): void
    {
        $this->seed(DatabaseSeeder::class);
        $project = Project::firstOrFail();

        $this->assertIsArray($project->stack);
        $this->assertContains('PHP', $project->stack);
        $this->assertTrue($project->tags->pluck('slug')->contains('sql'));

        $html = $this->get('/')->getContent();
        $this->assertStringNotContainsString('[&quot;PHP', $html);
        $this->assertStringNotContainsString('["PHP","SQL"', $html);
    }

    public function test_unknown_page_shows_custom_404(): void
    {
        $this->get('/no-existe')->assertNotFound()->assertSee('Esta página no existe');
    }
}
