<!doctype html>
<html lang="{{ app()->isLocale('en') ? 'en' : 'pt-BR' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ __('Fernando Lima Zocarato, desenvolvedor full stack em Ribeirão Preto: projetos, experiência e contato.') }}">
    <meta name="theme-color" content="#151617">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <meta property="og:title" content="Fernando Lima Zocarato — {{ __('Portfólio') }}">
    <meta property="og:description" content="{{ __('Desenvolvedor full stack em Ribeirão Preto. Projetos, experiência e contato.') }}">
    <meta property="og:image" content="{{ asset('images/projetos/conecta/inicio-1440.webp') }}">
    <meta property="og:type" content="website">
    <link rel="alternate" hreflang="pt-BR" href="{{ url('/') }}">
    <link rel="alternate" hreflang="en" href="{{ url('/en') }}">
    <title>Fernando Lima Zocarato — {{ __('Portfólio') }}</title>
    <script>
        (() => {
            const saved = localStorage.getItem('fz-theme');
            const dark = saved !== 'light';
            document.documentElement.classList.toggle('dark', dark);
            document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#sobre" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:text-primary-foreground">{{ __('Pular para o conteúdo') }}</a>
    @yield('content')
</body>
</html>
