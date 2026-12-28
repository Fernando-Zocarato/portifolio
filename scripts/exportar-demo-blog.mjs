// Gera uma cópia estática, só de leitura, do blog de viagens com os textos de exemplo.
// uso: node scripts/exportar-demo-blog.mjs <endereço local do blog> <pasta public do blog> <endereço final> <pasta de saída>
import fs from 'node:fs/promises';
import path from 'node:path';

const [origin, publicDir, target, out] = process.argv.slice(2);
if (!out) throw new Error('Faltam argumentos: endereço local, pasta public, endereço final e pasta de saída.');

const notice = `<style>.aviso-demo{position:fixed;z-index:60;left:12px;bottom:12px;padding:.4rem .8rem;border-radius:8px;background:#17301f;color:#fff;font-size:.8125rem;pointer-events:none}a[href$="/busca"]{display:none!important}</style>
<script>addEventListener('submit',e=>{e.preventDefault();e.stopImmediatePropagation();const f=e.target;let p=f.querySelector('[data-aviso-demo]');if(!p){p=document.createElement('p');p.dataset.avisoDemo='';p.setAttribute('role','status');p.style.marginTop='.75rem';f.append(p)}p.textContent='Esta é uma demonstração: nada foi enviado.'},true)</script>`;
const banner = '<div class="aviso-demo">Demonstração com textos fictícios</div>';

const queue = ['/', '/feed.xml', '/pagina-que-nao-existe'];
const seen = new Set(queue);
const files = new Set();
const skip = /^\/(painel|entrar|sair|busca|storage|build|icones|esqueci|senha|manifest|sitemap|robots|sw\.js|sem-conexao)/;

const write = async (file, body) => {
    const full = path.join(out, file);
    await fs.mkdir(path.dirname(full), { recursive: true });
    await fs.writeFile(full, body);
};

await fs.rm(out, { recursive: true, force: true });
while (queue.length) {
    const page = queue.shift();
    const response = await fetch(origin + page);
    const missing = page === '/pagina-que-nao-existe';
    if (!response.ok && !missing) throw new Error(`${response.status} em ${page}`);
    let body = (await response.text()).replaceAll('\\/', '\u0000');
    for (const [, url] of body.matchAll(new RegExp(`${origin}([^"'\\s,)<>&\u0000]*(?:\u0000[^"'\\s,)<>&\u0000]*)*)`, 'g'))) {
        const clean = url.replaceAll('\u0000', '/').split('#')[0] || '/';
        if (clean.includes('?')) console.log('ignorado', clean);
        else if (!skip.test(clean) && !seen.has(clean) && !/\/comentarios$|^\/newsletter$/.test(clean)) (seen.add(clean), queue.push(clean));
    }
    // As fotos também aparecem com endereço curto, sem o domínio.
    for (const [photo] of body.replaceAll('\u0000', '/').matchAll(/\/storage\/[^"'\s,)<>&?#]+/g)) files.add(photo);
    body = body.replaceAll('\u0000', '\\/').replaceAll(origin, target).replaceAll(origin.replaceAll('/', '\\/'), target.replaceAll('/', '\\/')).replaceAll(encodeURIComponent(origin), encodeURIComponent(target));
    if (!page.endsWith('.xml')) {
        body = body
            .replace(/<meta name="csrf-token"[^>]*>/, '')
            .replace(/<input[^>]*name="_token"[^>]*>/g, '')
            .replace(/<link rel="manifest"[^>]*>/, '')
            .replace('</head>', () => `${notice}</head>`)
            .replace(/<body[^>]*>/, (tag) => tag + banner);
    }
    await write(missing ? '404.html' : page === '/' ? 'index.html' : page.endsWith('.xml') ? page : `${page}.html`, body);
}

for (const file of files) await write(file, await fs.readFile(path.join(publicDir, decodeURIComponent(file))));
for (const folder of ['build', 'icones']) await fs.cp(path.join(publicDir, folder), path.join(out, folder), { recursive: true });
await write('sw.js', '// A demonstração não guarda páginas para leitura sem conexão.\n');
await write('robots.txt', 'User-agent: *\nAllow: /\n');
await write('_headers', '/*\n  X-Robots-Tag: noindex\n  X-Content-Type-Options: nosniff\n');
console.log(`${seen.size} páginas e ${files.size} fotos em ${out}`);
