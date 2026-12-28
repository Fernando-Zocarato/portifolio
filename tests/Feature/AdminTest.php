<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\Project;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'admin.email' => 'fernando@example.com',
            'admin.password_hash' => Hash::make('uma-senha-segura'),
        ]);
    }

    public function test_dashboard_requires_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_only_configured_credentials_can_login(): void
    {
        $this->post('/admin/login', [
            'email' => 'outra-pessoa@example.com',
            'password' => 'uma-senha-segura',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => 'fernando@example.com',
            'password' => 'uma-senha-segura',
        ])->assertRedirect('/admin')->assertSessionHas('admin_authenticated', true);
    }

    public function test_authenticated_admin_can_update_profile(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->withSession(['admin_authenticated' => true])
            ->put('/admin/perfil', [
                'name' => 'Fernando Lima Zocarato',
                'tagline' => 'Nova frase principal',
                'about' => 'Novo texto completo sobre o perfil.',
                'email' => 'fernando@example.com',
            ])
            ->assertRedirect()
            ->assertSessionHas('admin_success');

        $this->assertSame('Nova frase principal', Profile::query()->first()->tagline);
    }

    public function test_admin_can_save_project_screens(): void
    {
        $project = [
            'title' => 'Projeto', 'summary' => 'Resumo do projeto.', 'technologies' => 'PHP, Vue',
            'color' => '#f2c14e', 'sort_order' => 1,
            'gallery' => "Início | /images/a.webp | /images/b.webp\nPainel | https://example.com/c.webp",
        ];
        $this->withSession(['admin_authenticated' => true]);

        $this->post('/admin/projetos', $project)->assertSessionHasNoErrors();

        $saved = Project::query()->sole();
        $this->assertCount(2, $saved->screens());
        $this->assertNull($saved->screens()[1]['mobile']);
        $this->assertSame('#14171a', $saved->textColor());

        $this->post('/admin/projetos', [...$project, '_form' => 'project-new', 'gallery' => 'Início | javascript:alert(1)'])
            ->assertSessionHasErrors();
        $this->get('/admin')->assertOk()->assertSee('/images/a.webp')->assertSee('javascript:alert(1)');
    }
}
