<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portfólio pessoal de Fernando Zocarato: projetos, tecnologias e contato.">
    <meta name="theme-color" content="#dde2e5" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#151617" media="(prefers-color-scheme: dark)">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <meta property="og:title" content="Fernando Zocarato — Portfólio">
    <meta property="og:description" content="Transformando ideias em experiências digitais claras e funcionais.">
    <meta property="og:image" content="{{ asset('images/projetos/conecta/inicio-1440.webp') }}">
    <meta property="og:type" content="website">
    <title>Fernando Zocarato — Portfólio</title>
    <script>
        (() => {
            const saved = localStorage.getItem('fz-theme');
            const dark = saved ? saved === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
            document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#projetos" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:text-primary-foreground">Pular para o conteúdo</a>
    @yield('content')
</body>
</html>
