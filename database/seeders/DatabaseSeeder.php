<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate: rodar o seed de novo não apaga o que foi editado no painel.
        Profile::query()->firstOrCreate(['name' => 'Fernando Zocarato'], [
            'tagline' => 'Transformando ideias em experiências digitais claras e funcionais',
            'about' => "Desenvolvedor interessado em construir interfaces claras, sistemas confiáveis e experiências que resolvem problemas reais.\n\nGosto de construir produtos com foco em clareza, boa arquitetura e experiência de uso. Curioso por natureza, aprendo continuamente e valorizo colaboração honesta.\n\nMeu foco atual são aplicações web full-stack, APIs com Laravel e interfaces com Blade e Tailwind, com atenção a boas práticas e acessibilidade.",
            'github' => 'https://github.com/Fernando-Zocarato',
        ]);

        foreach ([
            ['PHP', 'backend'], ['Laravel', 'backend'], ['JavaScript', 'frontend'],
            ['Blade', 'frontend'], ['Tailwind CSS', 'frontend'], ['MySQL', 'database'],
            ['Git', 'tools'], ['GitHub', 'tools'],
        ] as $index => [$name, $category]) {
            Skill::query()->firstOrCreate(['name' => $name], [
                'category' => $category,
                'sort_order' => $index,
            ]);
        }

        Project::query()->firstOrCreate(['title' => 'Conecta'], [
            'summary' => 'Plataforma de eventos gratuitos. Quem participa busca por cidade ou assunto, se inscreve e recebe um ingresso com QR code. Quem organiza publica o evento, acompanha as inscrições e confirma a entrada pelo código.',
            'technologies' => ['Laravel', 'Vue', 'TypeScript'],
            'code_url' => 'https://github.com/Fernando-Zocarato/eventos',
            'image_url' => '/images/projetos/conecta/inicio-1440.webp',
            'color' => '#c21b4b',
            'gallery' => [
                $this->screen('Início', 'inicio'),
                $this->screen('Evento', 'evento'),
                $this->screen('Ingresso', 'ingresso'),
                $this->screen('Painel de quem organiza', 'painel'),
            ],
            'is_demo' => true,
            'sort_order' => 0,
        ]);
    }

    private function screen(string $label, string $file): array
    {
        return [
            'label' => $label,
            'image' => "/images/projetos/conecta/{$file}-1440.webp",
            'mobile' => "/images/projetos/conecta/{$file}-390.webp",
        ];
    }
}
