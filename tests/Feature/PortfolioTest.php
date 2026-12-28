<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Project;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_static_site_has_no_form_or_local_address(): void
    {
        $this->seed(DatabaseSeeder::class);
        $output = storage_path('framework/testing/site');

        $this->artisan('portfolio:exportar', ['url' => 'https://exemplo.test', '--saida' => $output])->assertSuccessful();

        $html = file_get_contents("$output/index.html");
        $this->assertStringContainsString('Conecta', $html);
        $this->assertStringContainsString('https://exemplo.test/images/', $html);
        $this->assertStringNotContainsString('<form', $html);
        $this->assertStringNotContainsString('_token', $html);
        $this->assertStringNotContainsString('localhost', $html);
        $this->assertFileExists("$output/images/projetos/por-ai/mapa-390.webp");
        File::deleteDirectory($output);
    }

    public function test_home_renders_portfolio(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Fernando Zocarato')
            ->assertSee('Conecta')
            ->assertSee('/images/projetos/conecta/inicio-1440.webp')
            ->assertSee('https://github.com/Fernando-Zocarato/eventos')
            ->assertSee('https://conecta-eventos.conecta-eventos.workers.dev')
            ->assertSee('https://por-ai-blog.conecta-eventos.workers.dev')
            ->assertSee('Wikimedia Commons')
            ->assertSee('Projeto demonstrativo');
    }

    public function test_contact_is_validated_and_persisted(): void
    {
        $this->post('/contato', [
            'name' => 'Visitante',
            'email' => 'visitante@example.com',
            'subject' => 'Novo projeto',
            'message' => 'Gostaria de conversar sobre um projeto.',
        ])->assertRedirect('/')->assertSessionHas('success');

        $this->assertDatabaseHas(ContactMessage::class, ['email' => 'visitante@example.com']);
    }

    public function test_seeded_images_exist(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (Project::query()->get()->flatMap->screens() as $screen) {
            $this->assertFileExists(public_path($screen['image']));
            $this->assertFileExists(public_path($screen['mobile']));
        }
    }

    public function test_home_works_without_content(): void
    {
        $this->get('/')->assertOk()->assertSee('Fernando Zocarato');
    }

    public function test_contact_errors_are_shown_in_portuguese(): void
    {
        $this->post('/contato', ['name' => 'Visitante'])
            ->assertSessionHasErrors(['email' => 'Preencha este campo.']);
    }

    public function test_api_contracts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->getJson('/api/profile')->assertOk()->assertJsonPath('name', 'Fernando Zocarato');
        $this->getJson('/api/skills')->assertOk()->assertJsonStructure([['name', 'category']]);
        $this->getJson('/api/projects')->assertOk()->assertJsonStructure([['id', 'title', 'technologies', 'isDemo']]);
        $this->getJson('/api/experiences')->assertOk()->assertExactJson([]);
    }
}
