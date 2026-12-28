<?php

namespace App\Console\Commands;

use App\Http\Controllers\PortfolioController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;

class ExportSite extends Command
{
    protected $signature = 'portfolio:exportar {url : Endereço final do site} {--saida= : Pasta de saída}';

    protected $description = 'Gera o portfólio como site estático, sem painel e sem formulário';

    public function handle(PortfolioController $portfolio): int
    {
        $url = rtrim($this->argument('url'), '/');
        $output = $this->option('saida') ?: storage_path('app/site');

        URL::forceRootUrl($url);
        URL::forceScheme(parse_url($url, PHP_URL_SCHEME));
        $html = $portfolio->index()->with('static', true)->render();
        $locale = app()->getLocale();
        $english = $portfolio->english()->with('static', true)->render();
        app()->setLocale($locale);

        File::deleteDirectory($output);
        File::ensureDirectoryExists($output);
        File::put("$output/index.html", $html);
        File::put("$output/en.html", $english);
        File::copyDirectory(public_path('build'), "$output/build");
        File::copyDirectory(public_path('images'), "$output/images");
        File::copy(public_path('favicon.svg'), "$output/favicon.svg");
        File::put("$output/robots.txt", "User-agent: *\nAllow: /\n");
        File::put("$output/_headers", "/*\n  X-Content-Type-Options: nosniff\n  Referrer-Policy: strict-origin-when-cross-origin\n  X-Frame-Options: DENY\n/build/assets/*\n  Cache-Control: public, max-age=31536000, immutable\n");
        $this->info("Site gerado em $output");

        return self::SUCCESS;
    }
}
