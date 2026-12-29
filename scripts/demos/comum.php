<?php

// Base das demonstrações: abre um projeto Laravel com banco temporário e grava as páginas em arquivos.
use Illuminate\Contracts\Console\Kernel as Console;
use Illuminate\Contracts\Http\Kernel as Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('memory_limit', '1G');
[, $project, $url, $output] = array_pad($argv, 4, null);
if (! $output) {
    exit("uso: php $argv[0] <pasta do projeto> <endereço final> <pasta de saída>\n");
}
$url = rtrim($url, '/');

require "$project/vendor/autoload.php";
$app = require "$project/bootstrap/app.php";
$app->make(Console::class)->bootstrap();
config([
    'app.debug' => true, 'app.url' => $url, 'app.key' => 'base64:'.base64_encode(random_bytes(32)),
    'database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:',
    'session.driver' => 'array', 'cache.default' => 'array',
]);
DB::purge('sqlite');
$app->make(Console::class)->call('migrate', ['--force' => true]);
URL::forceRootUrl($url);
URL::forceScheme(parse_url($url, PHP_URL_SCHEME));

function entrar(): object
{
    $user = App\Models\User::query()->forceCreate(['name' => 'Visitante', 'email' => 'visitante@example.com', 'password' => 'sem-senha']);
    Auth::setUser($user);

    return $user;
}

function pagina(string $path): string
{
    global $app, $url;
    $response = $app->make(Http::class)->handle(Request::create($url.$path));
    if ($response->getStatusCode() !== 200) {
        throw new RuntimeException("{$response->getStatusCode()} em $path: ".substr(strip_tags($response->getContent()), 0, 400));
    }

    // Links relativos funcionam em qualquer endereço.
    $html = str_replace([$url.'/', '"'.$url.'"', "'".$url."'"], ['/', '"/"', "'/'"], $response->getContent());

    return preg_replace('/<input[^>]*name="_token"[^>]*>/', '', $html);
}

function gravar(string $file, string $body): void
{
    global $output;
    @mkdir(dirname("$output/$file"), recursive: true);
    file_put_contents("$output/$file", $body);
}

function trocar(string $html, array $pairs): string
{
    foreach ($pairs as $from => $to) {
        if (! str_contains($html, $from)) {
            throw new RuntimeException("Trecho não encontrado: $from");
        }
        $html = str_replace($from, $to, $html);
    }

    return $html;
}

function finalizar(string $demo): void
{
    copy(__DIR__."/$demo.js", $GLOBALS['output'].'/demo.js');
    copy(__DIR__."/$demo.css", $GLOBALS['output'].'/demo.css');
    gravar('_headers', "/*\n  X-Robots-Tag: noindex\n  X-Content-Type-Options: nosniff\n");
    gravar('robots.txt', "User-agent: *\nAllow: /\n");
    echo "Demonstração gravada em {$GLOBALS['output']}\n";
}
