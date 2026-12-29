<?php

// Demonstração da loja EssenWear: o carrinho funciona no navegador de quem visita.
require __DIR__.'/comum.php';

use App\Models\CartItem;
use App\Models\Product;

$app->make(Illuminate\Contracts\Console\Kernel::class)->call('db:seed', ['--force' => true]);
Product::where('image', 'images/sobretudo.png')->update(['title' => 'Sobretudo de Lã Azul-Marinho', 'price' => 420, 'category' => 'Coleção Feminina']);
Product::where('image', 'images/vestido.png')->update(['category' => 'Coleção Feminina']);
Product::where('image', 'images/swaeter.png')->update(['title' => 'Suéter Listrado de Malha']);

$slugs = ['Coleção Masculina' => 'masculina', 'Coleção Feminina' => 'feminina', 'Acessórios' => 'acessorios'];
$adjust = function (string $html) use ($slugs): string {
    foreach ($slugs as $name => $slug) {
        $html = str_replace(['/category/'.rawurlencode($name), "/category/$name"], "/category/$slug", $html);
    }
    // Links que o projeto ainda não ligava a nenhuma tela.
    $html = str_replace(
        ['<a href="#" class="btn">Comprar', '<a href="" class="px-3">Novidades', '<a href="#">Ver Todos', '<a href="#">Compre tudo', 'lang="en"'],
        ['<a href="/#produtos-novidades" class="btn">Comprar', '<a href="/#produtos-novidades" class="px-3">Novidades', '<a href="/category/masculina">Ver Todos', '<a href="/category/feminina">Compre tudo', 'lang="pt-BR"'], $html);
    $html = preg_replace('#\s*<script src="[^"]*fontawesome[^"]*"[^>]*></script>#', '', $html);
    $html = preg_replace('#<a href="" class="px-3">(<img.*?>)</a>#', '<span class="px-3">$1</span>', $html);
    $html = preg_replace_callback('#(<img src="[^"]+" alt=")Camisa("[^>]*>\s*</div>\s*<h\d class="card-title[^>]*>)([^<]+)#', fn ($m) => $m[1].$m[3].$m[2].$m[3], $html);
    // O preço aparece no mesmo formato em todas as telas.
    $html = preg_replace_callback('#R\$ (\d+)(?:\.(\d{1,2}))?</p>#', fn ($m) => 'R$ '.$m[1].','.str_pad($m[2] ?? '', 2, '0').'</p>', $html);

    return trocar($html, ['</head>' => '<link rel="stylesheet" href="/demo.css"><script src="/produtos.js"></script><script src="/demo.js"></script></head>']);
};

foreach (['/' => 'index', '/login' => 'login', '/register' => 'register'] as $path => $file) {
    gravar("$file.html", $adjust(pagina($path)));
}
foreach ($slugs as $name => $slug) {
    gravar("category/$slug.html", $adjust(pagina('/category/'.rawurlencode($name))));
}
$products = Product::all();
foreach ($products as $product) {
    gravar("product/$product->id.html", $adjust(pagina("/product/$product->id")));
}

$user = entrar();
CartItem::create(['user_id' => $user->id, 'product_id' => 1, 'quantity' => 1, 'size' => 'M']);
$cart = preg_replace('#(Resumo do Pedido</h5>)(.*?)(<form action="/cart/confirm")#s', '$1<template id="item">$2</template><div id="itens"></div><p id="total"></p>$3', pagina('/cart'), count: $found);
if ($found !== 1) {
    throw new RuntimeException('A tela do carrinho mudou.');
}
gravar('cart.html', $adjust($cart));
gravar('produtos.js', 'window.PRODUTOS='.json_encode($products->mapWithKeys(fn ($p) => [$p->id => ['title' => $p->title, 'price' => (float) $p->price, 'image' => "/$p->image"]]), JSON_UNESCAPED_UNICODE).";\n");

foreach (['css', 'js', 'icons', 'images'] as $folder) {
    foreach (glob("$project/public/$folder/*") as $file) {
        $target = "$folder/".basename($file);
        gravar($target, file_get_contents($file));
        // As fotos originais têm até 6000 pixels; na tela bastam 1100.
        if (str_ends_with($file, '.jpg') && ($photo = imagecreatefromjpeg($file)) && imagesx($photo) > 1100) {
            imagejpeg(imagescale($photo, 1100), "$output/$target", 80);
        }
    }
}
finalizar('loja');
