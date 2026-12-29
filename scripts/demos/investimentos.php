<?php

// Demonstração do sistema de investimentos: empresas e cotações inventadas, sem consultar serviço nenhum.

namespace Stichoza\GoogleTranslate {
    // Os textos de exemplo já estão em português; assim nada sai para o tradutor.
    class GoogleTranslate
    {
        public function __construct(string $language = '') {}

        public function translate(string $text): string
        {
            return $text;
        }
    }
}

namespace {
    require __DIR__.'/comum.php';

    use App\Models\Ativo;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Http;

    mt_srand(7);
    $list = [];
    foreach (json_decode(file_get_contents(__DIR__.'/investimentos.json'), true) as [$code, $name, $type, $sector, $close, $change, $volume, $pe, $color, $about]) {
        $prices = [$close];
        for ($day = 1; $day < 66; $day++) {
            $prices[] = round($prices[$day - 1] / (1 + ($day === 1 ? $change / 100 : mt_rand(-160, 175) / 10000)), 2);
        }
        $list[$code] = ['stock' => $code, 'name' => $name, 'type' => $type, 'sector' => $sector, 'close' => $close, 'change' => $change, 'volume' => $volume,
            'market_cap' => (int) round($close * $volume * 37, -6), 'logo' => "/logos/$code.svg", 'pe' => $pe, 'about' => $about, 'prices' => array_reverse($prices)];
        gravar("logos/$code.svg", '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80"><rect width="80" height="80" rx="16" fill="'.$color.'"/><text x="40" y="51" text-anchor="middle" font-family="Arial,sans-serif" font-size="30" font-weight="700" fill="#fff">'.substr($code, 0, 2).'</text></svg>');
    }

    Http::preventStrayRequests();
    Http::fake(function ($request) use ($list) {
        parse_str(parse_url($request->url(), PHP_URL_QUERY) ?? '', $query);
        $code = basename(parse_url($request->url(), PHP_URL_PATH));
        if (isset($list[$code])) {
            $item = $list[$code];

            return Http::response(['results' => [['symbol' => $code, 'longName' => $item['name'], 'logourl' => $item['logo'], 'regularMarketPrice' => $item['close'], 'regularMarketChange' => $item['change'],
                'priceEarnings' => $item['pe'], 'summaryProfile' => ['sector' => $item['sector'], 'longBusinessSummary' => $item['about']]]]]);
        }
        $rows = collect($list)->where('type', $query['type']);
        if ($sort = $query['sortBy'] ?? null) {
            $sort = $sort === 'change_abs' ? 'change' : $sort;
            $rows = $query['sortOrder'] === 'asc' ? $rows->sortBy($sort) : $rows->sortByDesc($sort);
        }
        $rows = $rows->map(fn ($row) => ['type' => $query['limit'] > 10 ? 'Ação' : $row['type']] + $row);

        return Http::response(['stocks' => $rows->take((int) $query['limit'])->values()->all()]);
    });

    // Troca o nível de um título sem mudar o tamanho dele na tela.
    $heading = fn (string $html, string $from, string $to, string $class = ''): string => preg_replace_callback("#<$from(?: class=\"([^\"]*)\")?([^>]*)>(.*?)</$from>#s",
        fn ($found) => $class && ! str_contains($found[1], $class) ? $found[0] : "<$to class=\"$from $found[1]\"$found[2]>$found[3]</$to>", $html);
    // Nomes para leitores de tela: logotipo, setas de alta e queda; os outros ícones são só enfeite.
    $names = fn (string $html): string => preg_replace(
        ['#<i class="fa-solid fa-caret-up"#', '#<i class="fa-solid fa-caret-down"#', '#<i class="#', '#(<a class="navbar-brand"[^>]*><img )#', '#<img (?![^>]*alt=)#', '#<nav #', '#role="button"\s+(?=data-bs-toggle="dropdown")#'],
        ['<i role="img" aria-label="Alta" class="fa-solid fa-caret-up"', '<i role="img" aria-label="Queda" class="fa-solid fa-caret-down"', '<i aria-hidden="true" class="', '$1alt="Página inicial" ', '<img alt="" ', '<nav aria-label="Principal" ', 'aria-label="Pesquisar ativo" autocomplete="off" '], $html);
    $adjust = fn (string $html): string => trocar(str_replace(['href="#rankings"', 'href="#dicas"', 'href="#fiis"', 'id="btn-ranking" class="', '#btn-ranking', '>Fiis<', 'Miores volumes', 'Meu Site. Todos os direitos reservados.'],
        ['href="/#rankings"', 'href="/#dicas"', 'href="/#fiis"', 'class="btn-ranking ', '.btn-ranking', '>FIIs<', 'Maiores volumes', 'Carteira de Investimentos'], $names($html)), ['</head>' => '<link rel="stylesheet" href="/demo.css"></head>']);
    // Os valores da API saem com ponto; aqui ficam no formato brasileiro.
    $format = fn (string $html): string => preg_replace_callback('#(?<=<span>)\s*\d{4,}\s*(?=</span>)#', fn ($found) => number_format((int) trim($found[0]), 0, ',', '.'),
        preg_replace(['#(\d)\.(\d{2})(?=%)#', '#(R\$ \d+)\.(\d{2})(?=<)#', '#(card-title text-center fw-bold">\d+)\.(\d{2})(?=<)#'], '$1,$2', $html));
    // demo.js entra logo depois do jQuery, antes do código de cada página.
    $scripts = fn (string $html): string => preg_replace('#<script src="[^"]*jquery[^"]*"></script>#', '$0<script src="/dados.js"></script><script src="/demo.js"></script>', $html, 1);

    // A busca já monta o nome do tipo, mas mostrava o valor da API.
    $home = preg_replace('#(<span class="botao \$\{stock\.type\}">\s*)\$\{stock\.type\}#', '$1${type}', $scripts($format($adjust(pagina('/')))), 1, $found);
    if ($found !== 1) {
        throw new RuntimeException('A busca mudou.');
    }
    $home = $heading($heading($heading($heading($home, 'h2', 'h1', 'text-center'), 'h5', 'h3', 'p-2'), 'h5', 'p'), 'h4', 'h3');
    $home = trocar($home, ["type = 'ação'" => "type = 'Ação'", '<li class="dropdown-item">Nenhum resultado encontrado</li>
                    </ul>' => '<li class="dropdown-item">Digite pelo menos 3 letras</li>
                    </ul>']);
    // Este botão não levava a nenhuma tela no projeto.
    gravar('index.html', preg_replace('#<a href="">.*?</a>#s', '', $home));
    foreach (['entrar', 'login'] as $page) {
        $html = trocar($heading($heading($adjust(pagina("/$page")), 'h2', 'h1'), 'h5', 'h2'), ['<a href="#"></a>' => '<a href="/"><img src="/pie-chart.svg" height="40" alt="Página inicial"></a>', '<html>' => '<html lang="pt-BR">', '<body>' => '<body class="entrada">',
            '</head>' => '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@200..1000&display=swap"></head>']);
        $html = preg_replace_callback('#<input[^>]*\bid="(email|userName|txtSenha|repetir_senha)"#', fn ($found) => "<label for=\"$found[1]\">".['email' => 'Email', 'userName' => 'Nome', 'txtSenha' => 'Senha', 'repetir_senha' => 'Repita a senha'][$found[1]]."</label>$found[0]", $html);
        $html = preg_replace(['#<input type="checkbox" required>\s*<h3>(.*?)</h3>#s', '#<h3>(.*?)</h3>#s'], ['<input type="checkbox" id="termos" required><label for="termos">$1</label>', '<p>$1</p>'], $html);
        gravar("$page.html", trocar($html, ['</body>' => '<script src="/dados.js"></script><script src="/demo.js"></script></body>']));
    }
    foreach (['maiores_variacoes_positivas' => 'Maiores altas', 'maiores_variacoes_negativas' => 'Maiores baixas', 'maiores_volume_negociacao' => 'Maiores volumes'] as $ranking => $title) {
        gravar("listar/acoes/ranking/$ranking.html", trocar($heading($scripts($adjust(pagina("/listar/acoes/ranking/$ranking"))), 'h2', 'h1'), ['<title>Listar<' => "<title>$title<"]));
    }
    foreach ($list as $code => $item) {
        $html = $heading($heading($scripts($format($adjust(pagina("/acoes/acao/$code")))), 'h5', 'p'), 'h4', 'h2');
        gravar("acoes/acao/$code.html", preg_replace('#<span class="fw-bold fs-5">(.*?)</span>\s*<br>#', '<h1 class="fw-bold fs-5 m-0">$1</h1>', trocar($html, ['<title>Página Inicial<' => "<title>$code: {$item['name']}<"])));
    }

    DB::connection()->getPdo()->sqliteCreateFunction('DATE_FORMAT', fn ($date) => substr($date, 0, 7), 2);
    $user = entrar();
    Ativo::create(['tipo_de_ativo' => 'acoes', 'ativo' => 'EXEMPLO', 'data_de_compra' => now(), 'quantidade' => 1, 'preco' => 1, 'user_id' => $user->id]);
    $wallet = preg_replace(['#const totalPorMes = .*?;#', '#const dadosPorAtivo = .*?;#', '#<tbody>.*?</tbody>#s', '#(Valor aplicado</small>\s*<br>\s*<small)#', '#<input type="hidden" id="user_id"[^>]*>#', '#>\s*Bdrs\s*<#'],
        ['const totalPorMes = DEMO.porMes();', 'const dadosPorAtivo = DEMO.porTipo();', '<tbody></tbody>', '$1 id="valor-aplicado"', '', '>BDRs<'], pagina('/carteira'), count: $found);
    if ($found < 8) {
        throw new RuntimeException('A tela da carteira mudou.');
    }
    $wallet = $heading($heading($heading($heading($wallet, 'h1', 'h2', 'modal-title'), 'h3', 'h1', 'm-0'), 'h3', 'h2'), 'h4', 'h2');
    $wallet = $heading($wallet, 'h2', 'h3', 'accordion-header');
    // Os rótulos apontavam para campos sem id, e Esc não fechava a janela.
    gravar('carteira.html', trocar($scripts($adjust($wallet)), ['name="tipo_de_ativo"' => 'name="tipo_de_ativo" id="tipo_de_ativo"', 'name="ativo"' => 'name="ativo" id="ativo"', 'name="data_de_compra"' => 'name="data_de_compra" id="data_de_compra"',
        ' data-bs-keyboard="false"' => '', 'R$<span id="valor_total"' => 'R$ <span id="valor_total"', "value.replace('-', '/')" => "value.split('-').reverse().join('/')",
        'params.percent.toFixed(2)' => "params.percent.toFixed(2).replace('.', ',')"]));
    gravar('dados.js', 'window.ATIVOS='.json_encode(collect($list)->map(fn ($item) => ['type' => $item['type'], 'name' => $item['name'], 'prices' => $item['prices']]), JSON_UNESCAPED_UNICODE).";\n");
    foreach (['style.css', 'pie-chart.svg', 'image/banner-02.webp', 'image/up.svg', 'image/down.svg'] as $file) {
        gravar($file, file_get_contents("$project/public/$file"));
    }
    finalizar('investimentos');
}
