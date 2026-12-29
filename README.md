# Portfólio — Fernando Lima Zocarato

Portfólio pessoal em Laravel 13, Blade e Tailwind CSS. O site fica neutro e cada projeto traz a própria cor e as próprias telas.

## Recursos

- Temas claro e escuro, respeitando o sistema e persistidos no navegador
- Layout responsivo e acessível
- Conteúdo de perfil, tecnologias, projetos e experiências vindo do SQLite
- Área administrativa exclusiva em `/admin`, sem cadastro público
- Formulário com CSRF, validação, honeypot, rate limit e persistência
- API JSON em `/api/profile`, `/api/skills`, `/api/projects`, `/api/experiences` e `/api/contact`
- Seed com dados reais do currículo, sem e-mail nem telefone
- Página em português e em inglês (`/en`)
- Testes Feature

## Instalação

Requisitos: PHP 8.3 ou superior, Composer 2 e Node.js 20+. O projeto usa SQLite por padrão, em `database/database.sqlite` (arquivo local, fora do repositório porque guarda as mensagens recebidas).

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
npm run build
php artisan serve
```

Acesse `http://127.0.0.1:8000`.

## Área administrativa

O painel permite editar perfil, tecnologias, projetos e experiências, além de visualizar as mensagens recebidas. Não existe cadastro de usuários: somente as credenciais definidas no seu `.env` são aceitas.

1. Defina seu e-mail:

```env
ADMIN_EMAIL=seu-email@example.com
```

2. Gere o hash da sua senha (mínimo de 12 caracteres):

```bash
php artisan admin:password
```

3. Copie a linha `ADMIN_PASSWORD_HASH='...'` exibida pelo comando para o `.env` e limpe a configuração:

```bash
php artisan optimize:clear
```

Depois, acesse `http://127.0.0.1:8000/admin`. Não coloque a senha pura no `.env`; salve somente o hash gerado.

Para desenvolvimento dos assets:

```bash
npm run dev
```

## Versão em inglês

Os textos ficam em `lang/en.json`, com o texto em português como chave. Se um texto mudar no painel ou no seed, atualize a chave correspondente; sem tradução, ele aparece em português.

## Telas dos projetos

As imagens ficam em `public/images/projetos`. No painel, o campo “Telas” recebe uma por linha: `nome | imagem | imagem no celular`. O campo “Cor do projeto” pinta a faixa dele na página; o texto fica claro ou escuro conforme a cor.

## Banco de dados

SQLite é o padrão e mantém o banco dentro do próprio projeto. A configuração esperada no `.env` é:

```env
DB_CONNECTION=sqlite
```

Não é necessário definir `DB_DATABASE`; o Laravel usará `database/database.sqlite`.

## Testes

```bash
php artisan test
```

## Docker

```bash
docker compose up -d --build
docker compose exec app php artisan migrate --seed
```

## Demonstração do blog

O projeto "Por Aí" aparece no portfólio com uma cópia só de leitura, sem painel nem banco. Para atualizar, com o blog aberto no computador:

```
node scripts/exportar-demo-blog.mjs http://blog-viagens.test ../blog-viagens/public https://por-ai.fernando-zocarato.workers.dev storage/app/demo-blog
npx wrangler@4 deploy -c scripts/demo-blog.jsonc
```

## Demonstrações da loja e dos investimentos

"EssenWear" e "Carteira de Investimentos" também são publicados como cópias estáticas. Informe a pasta de cada projeto no computador:

```
php scripts/demos/loja.php <pasta do projeto> https://essenwear.fernando-zocarato.workers.dev storage/app/demo-loja
npx wrangler@4 deploy -c scripts/demo-loja.jsonc

php scripts/demos/investimentos.php <pasta do projeto> https://investimentos.fernando-zocarato.workers.dev storage/app/demo-investimentos
npx wrangler@4 deploy -c scripts/demo-investimentos.jsonc
```

## Publicar o portfólio

A versão publicada é estática: sem painel e sem formulário. Edite no painel do computador e depois rode:

```
npm run build
php artisan portfolio:exportar https://portifolio.fernando-zocarato.workers.dev
npx wrangler@4 deploy
```
