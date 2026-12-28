@extends('layouts.app')

@section('content')
@php
    $name = $profile->name ?? 'Fernando Lima Zocarato';
    // Na versão publicada não há formulário: os links de contato ficam junto do texto.
    $linksOnly = $static ?? false;
    $links = array_filter([
        $profile?->email => $profile?->email ? 'mailto:'.$profile->email : null,
        'LinkedIn' => $profile?->linkedin,
        'GitHub' => $profile?->github,
    ]);
    // Projetos com imagens ganham destaque; os sistemas internos entram junto da experiência.
    [$featured, $systems] = $projects->partition(fn ($project) => $project->screens() !== []);
    $nav = array_filter([
        'sobre' => 'Sobre',
        'experiencia' => $experiences->isNotEmpty() ? 'Experiência' : null,
        'projetos' => $featured->isNotEmpty() ? 'Projetos' : null,
        'contato' => 'Contato',
    ]);
    $english = app()->isLocale('en');
    $groups = ['backend' => 'Servidor', 'frontend' => 'Interface', 'database' => 'Banco de dados', 'tools' => 'Ferramentas'];
@endphp

<div class="page wrap">
    <header class="side">
        <div>
            <h1>{{ $name }}</h1>
            <p class="side-role">{{ __('Desenvolvedor full stack') }}</p>
            @if($profile?->location)<p class="side-place">{{ __($profile->location) }}</p>@endif
            <ul class="profile-links">@foreach($links as $label => $href)<li><a href="{{ $href }}" @if(! str_starts_with($href, 'mailto:')) target="_blank" rel="noopener noreferrer" @endif>{{ $label }}</a></li>@endforeach</ul>
        </div>
        <div class="side-menu">
            <nav aria-label="{{ __('Navegação principal') }}">@foreach($nav as $id => $label)<a href="#{{ $id }}">{{ __($label) }}</a>@endforeach</nav>
            <a class="side-option" href="{{ $english ? url('/') : url('/en') }}" lang="{{ $english ? 'pt-BR' : 'en' }}" hreflang="{{ $english ? 'pt-BR' : 'en' }}"><i data-lucide="languages" class="h-4 w-4"></i>{{ $english ? 'Português' : 'English' }}</a>
            <button id="theme-toggle" class="theme-toggle side-option" type="button"><span class="dark:hidden"><i data-lucide="moon" class="h-4 w-4"></i>{{ __('Tema escuro') }}</span><span class="hidden dark:inline-flex"><i data-lucide="sun" class="h-4 w-4"></i>{{ __('Tema claro') }}</span></button>
        </div>
    </header>

    <main>
        <section id="sobre" class="about">
            <h2 class="lead">{{ __($profile->tagline ?? 'Sobre') }}</h2>
            <div class="about-text">@foreach(preg_split('/\R{2,}/', trim($profile->about ?? '')) as $paragraph)<p>{{ __($paragraph) }}</p>@endforeach</div>
            <dl class="facts">
                @foreach(array_filter(['Formação' => $profile?->education, 'Idiomas' => $profile?->languages]) as $label => $value)<div><dt>{{ __($label) }}</dt><dd>{{ __($value) }}</dd></div>@endforeach
                @foreach($skills->groupBy('category') as $category => $items)<div><dt>{{ __($groups[$category] ?? ($category ?: 'Outras')) }}</dt><dd>{{ $items->pluck('name')->join(', ') }}</dd></div>@endforeach
            </dl>
        </section>

        @if($experiences->isNotEmpty())
            <section id="experiencia" class="work">
                <h2>{{ __('Experiência') }}</h2>
                @foreach($experiences->groupBy('company') as $company => $jobs)
                    <p class="work-place">{{ $company }}</p>
                    <ol class="jobs">
                        @foreach($jobs as $job)
                            <li>
                                <p class="job-date">{{ $job->start_date->locale(app()->getLocale())->translatedFormat('M Y') }} {{ $english ? 'to' : 'a' }} {{ $job->end_date?->locale(app()->getLocale())->translatedFormat('M Y') ?? ($english ? 'today' : 'hoje') }}</p>
                                <div><h3>{{ __($job->role) }}</h3><p>{{ __($job->description) }}</p></div>
                            </li>
                        @endforeach
                    </ol>
                @endforeach
                @if($systems->isNotEmpty())
                    <p class="work-place">{{ __('Sistemas em que trabalho') }}</p>
                    <ul class="jobs">
                        @foreach($systems as $system)<li><h3>{{ __($system->title) }}</h3><p>{{ __($system->summary) }}</p></li>@endforeach
                    </ul>
                @endif
            </section>
        @endif

        @if($featured->isNotEmpty())
            {{-- Com espaço na tela, a seção fica parada e a rolagem troca os projetos (resources/js/app.js). --}}
            <section id="projetos" class="projects" style="--count: {{ $featured->count() }}">
                <div class="projects-view">
                    <div class="projects-head">
                        <h2>{{ __('Projetos') }}</h2>
                        @if($featured->count() > 1)<div class="project-picker" role="group" aria-label="{{ __('Escolher projeto') }}">@foreach($featured as $project)<button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ __($project->title) }}</button>@endforeach</div>@endif
                    </div>
                    <div class="deck">
                        @foreach($featured as $project)
                            @php($screens = $project->screens())
                            <article @class(['project', 'is-current' => $loop->first]) data-showcase style="--project: {{ $project->color ?? '#2c3135' }}">
                                <div class="stage">
                                @foreach($screens as $screen)
                                    <figure class="screen @if($loop->first) is-active @endif" @if(! $loop->first) aria-hidden="true" @endif>
                                        @if($screen['mobile'] ?? null)<picture><source media="(max-width: 640px)" srcset="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="><img class="screen-wide" src="{{ $screen['image'] }}" @if($set = $project->sizesFor($screen['image'])) srcset="{{ $set }}" sizes="(max-width: 999px) 80vw, 54vw" @endif alt="{{ __($project->title) }}: {{ __($screen['label']) }}" width="1440" height="900" @if(! $loop->parent->first || ! $loop->first) loading="lazy" @endif></picture>@else<img class="screen-wide" src="{{ $screen['image'] }}" @if($set = $project->sizesFor($screen['image'])) srcset="{{ $set }}" sizes="(max-width: 999px) 80vw, 54vw" @endif alt="{{ __($project->title) }}: {{ __($screen['label']) }}" width="1440" height="900" @if(! $loop->parent->first || ! $loop->first) loading="lazy" @endif>@endif
                                        @if($screen['mobile'] ?? null)<img class="screen-phone" src="{{ $screen['mobile'] }}" alt="{{ __($project->title) }} {{ __('no celular') }}: {{ __($screen['label']) }}" width="390" height="844" @if(! $loop->first) loading="lazy" @endif>@endif
                                    </figure>
                                @endforeach
                                </div>
                                <div class="project-text">
                                    @if(count($screens) > 1)
                                        <div class="screen-tabs" role="group" aria-label="{{ __('Telas do projeto') }} {{ __($project->title) }}">
                                            @foreach($screens as $screen)<button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ __($screen['label']) }}</button>@endforeach
                                        </div>
                                    @endif
                                    <h3>{{ __($project->title) }}</h3>
                                    <p class="project-summary">{{ __($project->summary) }}</p>
                                    <p class="project-note">{{ __('Feito com') }} {{ collect($project->technologies)->join(', ', $english ? ' and ' : ' e ') }}.@if($project->is_demo) {{ __('Projeto demonstrativo, com dados fictícios.') }}@endif @if($project->note){{ __($project->note) }}@endif</p>
                                    <div class="project-links">
                                        @if($project->demo_url)<a class="ui-button ui-button-primary" href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer">{{ __('Abrir o projeto') }}<i data-lucide="external-link" class="h-4 w-4"></i></a>@endif
                                        @if($project->code_url)<a class="ui-button ui-button-outline" href="{{ $project->code_url }}" target="_blank" rel="noopener noreferrer">{{ __('Ver o código') }}<i data-lucide="external-link" class="h-4 w-4"></i></a>@endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section id="contato" class="contact">
            <h2>{{ __('Contato') }}</h2>
            <p>{{ __($linksOnly ? 'Para falar de trabalho ou de um projeto, me chame por aqui.' : 'Conte o que você precisa.') }}</p>
            <ul class="profile-links">@foreach($links as $label => $href)<li><a href="{{ $href }}" @if(! str_starts_with($href, 'mailto:')) target="_blank" rel="noopener noreferrer" @endif>{{ $label }}</a></li>@endforeach</ul>
            @unless($linksOnly)
            <form action="{{ route('contact.store') }}#contato" method="post">@csrf
                <input type="hidden" name="idioma" value="{{ app()->getLocale() }}">
                <input class="hidden" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
                @if(session('success'))<p class="form-note" role="status">{{ session('success') }}</p>@endif
                @if($errors->any())<p class="form-note is-error" role="alert">{{ __('A mensagem não foi enviada. Confira os campos marcados.') }}</p>@endif
                @foreach([['name', 'Nome', 'text', 'name'], ['email', 'E-mail', 'email', 'email'], ['subject', 'Assunto', 'text', 'off']] as [$field, $label, $type, $autocomplete])
                    <label @class(['span-2' => $field === 'subject'])>{{ __($label) }}<input class="ui-input" type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" required @error($field) aria-invalid="true" @enderror>@error($field)<span class="field-error">{{ $message }}</span>@enderror</label>
                @endforeach
                <label class="span-2">{{ __('Mensagem') }}<textarea class="ui-input" name="message" rows="6" required @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>@error('message')<span class="field-error">{{ $message }}</span>@enderror</label>
                <button class="ui-button ui-button-primary ui-button-lg" type="submit">{{ __('Enviar mensagem') }}</button>
            </form>
            @endunless
        </section>

        <footer class="site-footer"><p>© {{ now()->year }} {{ $name }}</p><a href="#">{{ __('Voltar ao topo') }}</a></footer>
    </main>
</div>
@endsection
