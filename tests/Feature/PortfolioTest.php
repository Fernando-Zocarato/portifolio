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

    public function test_english_version_is_fully_translated(): void
    {
        $this->seed(DatabaseSeeder::class);

        $html = $this->get('/en')->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Full Stack Developer II')
            ->assertSee('Feb 2026 to today')
            ->assertSee('Open the project')
            ->assertSee('An online clothing store.')
            ->assertSee('Investment Tracker')
            ->assertSee('https://essenwear.fernando-zocarato.workers.dev')
            ->assertSee('https://investimentos.fernando-zocarato.workers.dev')
            ->assertDontSee('Carteira')
            ->assertDontSee('Carrinho')
            ->getContent();
        $text = strip_tags(preg_replace('/<(script|style)\b.*?<\/\1>/s', '', $html));

        // Só nomes próprios e o botão de voltar ao português continuam em português.
        $text = str_replace(['Centro Universitário Barão de Mauá', 'Ribeirão Preto', 'Por Aí', 'Português'], '', html_entity_decode($text));
        $this->assertDoesNotMatchRegularExpression('/[ãõçáéíóúâêô]/iu', $text);
    }

    public function test_contact_errors_follow_the_page_language(): void
    {
        $this->post('/contato', ['name' => 'Visitor', 'idioma' => 'en'])
            ->assertSessionHasErrors(['email' => 'Fill in this field.']);
    }

    public function test_home_renders_portfolio(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Fernando Lima Zocarato')
            ->assertSee('Conecta')
            ->assertSee('/images/projetos/conecta/inicio-1440.webp')
            ->assertDontSee('Ver o código')
            ->assertSee('https://conecta.fernando-zocarato.workers.dev')
            ->assertSee('https://por-ai.fernando-zocarato.workers.dev')
            ->assertSee('Wikimedia Commons')
            ->assertSee('EssenWear')
            ->assertSee('/images/projetos/essenwear/inicio-1440.webp')
            ->assertSee('https://essenwear.fernando-zocarato.workers.dev')
            ->assertSee('Carteira de Investimentos')
            ->assertSee('/images/projetos/investimentos/inicio-1440.webp')
            ->assertSee('https://investimentos.fernando-zocarato.workers.dev')
            ->assertSee('As empresas e os preços da demonstração são inventados.')
            ->assertSee('Desenvolvedor Full Stack II')
            ->assertSee('Área do Professor')
            ->assertSee('Ciência da Computação')
            ->assertSee('linkedin.com/in/fernando-zocarato-5a258122a')
            ->assertDontSee('@gmail.com')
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
        $this->get('/')->assertOk()->assertSee('Fernando Lima Zocarato');
    }

    public function test_contact_errors_are_shown_in_portuguese(): void
    {
        $this->post('/contato', ['name' => 'Visitante'])
            ->assertSessionHasErrors(['email' => 'Preencha este campo.']);
    }

    public function test_api_contracts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->getJson('/api/profile')->assertOk()->assertJsonPath('name', 'Fernando Lima Zocarato');
        $this->getJson('/api/skills')->assertOk()->assertJsonStructure([['name', 'category']]);
        $this->getJson('/api/projects')->assertOk()->assertJsonStructure([['id', 'title', 'technologies', 'isDemo']]);
        $this->getJson('/api/experiences')->assertOk()->assertJsonCount(3)->assertJsonPath('0.role', 'Desenvolvedor Full Stack II');
    }
}
