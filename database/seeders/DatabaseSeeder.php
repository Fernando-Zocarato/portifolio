<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // firstOrCreate: rodar o seed de novo não apaga o que foi editado no painel.
        Profile::query()->firstOrCreate(['name' => 'Fernando Lima Zocarato'], [
            'tagline' => 'Faço sistemas que alunos e professores usam todos os dias.',
            'about' => "Trabalho há mais de quatro anos no Centro Universitário Barão de Mauá, hoje como Desenvolvedor Full Stack II. Participo de todas as etapas, do levantamento do que precisa ser feito até colocar no ar e manter funcionando.\n\nTrabalho principalmente com PHP, Laravel e JavaScript, e também com Java e Spring Boot. Boa parte do meu tempo vai para integrar sistemas e deixar consultas ao banco mais rápidas.",
            'location' => 'Ribeirão Preto, SP',
            'education' => 'Ciência da Computação, Centro Universitário Barão de Mauá, 2025',
            'languages' => 'Português, inglês avançado e espanhol intermediário',
            'github' => 'https://github.com/Fernando-Zocarato',
            'linkedin' => 'https://www.linkedin.com/in/fernando-zocarato-5a258122a',
        ]);

        foreach ([
            ['PHP', 'backend'], ['Laravel', 'backend'], ['Java', 'backend'], ['Spring Boot', 'backend'],
            ['JavaScript', 'frontend'], ['TypeScript', 'frontend'], ['Vue.js', 'frontend'], ['React', 'frontend'],
            ['Blade', 'frontend'], ['Tailwind CSS', 'frontend'], ['Bootstrap', 'frontend'],
            ['SQL Server', 'database'], ['MySQL', 'database'], ['PostgreSQL', 'database'],
            ['Git', 'tools'], ['GitHub', 'tools'], ['Docker', 'tools'], ['Linux', 'tools'], ['PHPUnit', 'tools'],
        ] as $index => [$name, $category]) {
            Skill::query()->firstOrCreate(['name' => $name], [
                'category' => $category,
                'sort_order' => $index,
            ]);
        }

        Project::query()->firstOrCreate(['title' => 'Conecta'], [
            'summary' => 'Plataforma de eventos gratuitos. Quem participa busca por cidade ou assunto, se inscreve e recebe um ingresso com QR code. Quem organiza publica o evento, acompanha as inscrições e confirma a entrada pelo código.',
            'technologies' => ['Laravel', 'Vue', 'TypeScript'],
            'demo_url' => 'https://conecta.fernando-zocarato.workers.dev',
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

        Project::query()->firstOrCreate(['title' => 'Por Aí'], [
            'summary' => 'Blog de viagens em que a foto vem primeiro. Cada relato tem galeria, comentários e o lugar marcado no mapa. No painel, quem administra escreve os relatos, aprova comentários, responde mensagens e acompanha os inscritos.',
            'technologies' => ['Laravel', 'Blade', 'Tailwind CSS', 'MySQL'],
            'demo_url' => 'https://por-ai.fernando-zocarato.workers.dev',
            'image_url' => '/images/projetos/por-ai/inicio-1440.webp',
            'color' => '#2c5237',
            'gallery' => [
                $this->screen('Início', 'inicio', 'por-ai'),
                $this->screen('Relato', 'relato', 'por-ai'),
                $this->screen('Mapa', 'mapa', 'por-ai'),
                $this->screen('Todos os relatos', 'lista', 'por-ai'),
            ],
            'is_demo' => false,
            'note' => 'A demonstração é só para leitura e usa textos fictícios. Fotos do Wikimedia Commons (CC BY e CC BY-SA), com a autoria em cada relato.',
            'sort_order' => 1,
        ]);

        Project::query()->firstOrCreate(['title' => 'Diário Eletrônico'], [
            'summary' => 'Sistema para professores registrarem aulas, faltas e notas. A tela inicial mostra as aulas do dia e o que está atrasado. O coordenador acompanha as pendências e aprova alterações de notas.',
            'technologies' => ['Laravel', 'Blade', 'Tailwind CSS'],
            'image_url' => '/images/projetos/diario/hoje-1440.webp',
            'color' => '#144184',
            'gallery' => [
                $this->screen('Hoje', 'hoje', 'diario'),
                $this->screen('Aulas e faltas', 'aulas', 'diario'),
                $this->screen('Notas', 'notas', 'diario'),
                $this->screen('Diário de classe', 'diario', 'diario'),
            ],
            'is_demo' => true,
            'sort_order' => 2,
        ]);

        Project::query()->firstOrCreate(['title' => 'EssenWear'], [
            'summary' => 'Loja de roupas online. Quem compra navega por categoria, escolhe o tamanho, coloca as peças no carrinho, revisa e confirma o pedido.',
            'technologies' => ['Laravel', 'Blade', 'Bootstrap', 'jQuery', 'MySQL'],
            'demo_url' => 'https://essenwear.fernando-zocarato.workers.dev',
            'image_url' => '/images/projetos/essenwear/inicio-1440.webp',
            'color' => '#262d3d',
            'gallery' => [
                $this->screen('Início', 'inicio', 'essenwear'),
                $this->screen('Categoria', 'categoria', 'essenwear'),
                $this->screen('Produto', 'produto', 'essenwear'),
                $this->screen('Carrinho', 'carrinho', 'essenwear'),
            ],
            'is_demo' => true,
            'sort_order' => 3,
        ]);

        Project::query()->firstOrCreate(['title' => 'Carteira de Investimentos'], [
            'summary' => 'Consulta de ações e fundos imobiliários, com rankings de altas, baixas e volume e o gráfico de preço de cada ativo. Na carteira, cada pessoa vê como o valor investido evoluiu e como está dividido.',
            'technologies' => ['Laravel', 'Blade', 'Bootstrap', 'jQuery', 'ECharts', 'MySQL'],
            'demo_url' => 'https://investimentos.fernando-zocarato.workers.dev',
            'image_url' => '/images/projetos/investimentos/inicio-1440.webp',
            'color' => '#176c6e',
            'gallery' => [
                $this->screen('Início', 'inicio', 'investimentos'),
                $this->screen('Ativo', 'ativo', 'investimentos'),
                $this->screen('Carteira', 'carteira', 'investimentos'),
                $this->screen('Ranking', 'ranking', 'investimentos'),
            ],
            'is_demo' => true,
            'note' => 'As empresas e os preços da demonstração são inventados.',
            'sort_order' => 4,
        ]);

        // Sistemas internos: sem imagem nem link, aparecem junto da experiência.
        foreach ([
            ['Área do Aluno', 'Portal de matrícula, consultas acadêmicas, documentos e informações financeiras. Crio funcionalidades, faço integrações e melhoro o desempenho.', ['PHP', 'Laravel', 'JavaScript', 'SQL Server']],
            ['Área do Professor', 'Portal de turmas, notas, frequência e materiais didáticos. Participo do desenvolvimento e da modernização.', ['PHP', 'Laravel', 'JavaScript', 'SQL Server']],
            ['Sistema de Vestibular', 'Inscrições, geração de boletos e acompanhamento de candidatos, integrado aos sistemas acadêmico e financeiro.', ['PHP', 'Laravel', 'JavaScript', 'SQL Server']],
        ] as $index => [$title, $summary, $technologies]) {
            Project::query()->firstOrCreate(['title' => $title], [
                'summary' => $summary,
                'technologies' => $technologies,
                'is_demo' => false,
                'sort_order' => 10 + $index,
            ]);
        }

        foreach ([
            ['Desenvolvedor Full Stack II', '2026-02-01', null, 'Lidero tecnicamente o desenvolvimento de funcionalidades críticas, participo da modernização da Área do Aluno e da Área do Professor, crio APIs e integro sistemas da instituição.'],
            ['Desenvolvedor Full Stack I', '2024-08-01', '2026-01-31', 'Evolução e sustentação dos portais acadêmicos: investigação de problemas, novas funcionalidades, APIs e consultas SQL mais rápidas, em conjunto com as áreas responsáveis.'],
            ['Desenvolvedor Full Stack', '2022-04-01', '2024-08-01', 'Desenvolvimento e manutenção dos sistemas web da instituição, com interfaces responsivas, correções e início da modernização dos portais.'],
        ] as $index => [$role, $start, $end, $description]) {
            Experience::query()->firstOrCreate(['role' => $role, 'company' => 'Centro Universitário Barão de Mauá'], [
                'start_date' => $start,
                'end_date' => $end,
                'description' => $description,
                'sort_order' => $index,
            ]);
        }
    }

    private function screen(string $label, string $file, string $folder = 'conecta'): array
    {
        return [
            'label' => $label,
            'image' => "/images/projetos/{$folder}/{$file}-1440.webp",
            'mobile' => "/images/projetos/{$folder}/{$file}-390.webp",
        ];
    }
}
