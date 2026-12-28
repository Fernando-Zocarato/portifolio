@extends('layouts.app')

@section('content')
@php
    $name = $profile->name ?? 'Fernando Zocarato';
    $nav = array_filter([
        'projetos' => $projects->isNotEmpty() ? 'Projetos' : null,
        'sobre' => 'Sobre',
        'experiencia' => $experiences->isNotEmpty() ? 'Experiência' : null,
        'contato' => 'Contato',
    ]);
    $groups = ['backend' => 'Servidor', 'frontend' => 'Interface', 'database' => 'Banco de dados', 'tools' => 'Ferramentas'];
@endphp

<header class="site-header wrap">
    <a href="#inicio" class="site-name">{{ $name }}</a>
    <nav aria-label="Navegação principal">
        @foreach($nav as $id => $label)<a class="nav-link" href="#{{ $id }}">{{ $label }}</a>@endforeach
    </nav>
    <button id="theme-toggle" class="ui-icon-button" type="button" aria-label="Alternar tema claro e escuro"><i data-lucide="moon" class="h-5 w-5 dark:hidden"></i><i data-lucide="sun" class="hidden h-5 w-5 dark:block"></i></button>
</header>

<main>
    <section id="inicio" class="intro wrap">
        <h1>{{ $name }}</h1>
        <div>
            <p>{{ $profile->tagline ?? '' }}</p>
            @if(($static ?? false) && ! $profile?->email && ! $profile?->linkedin && $profile?->github)
                <a class="ui-button ui-button-primary ui-button-lg" href="{{ $profile->github }}" target="_blank" rel="noopener noreferrer">Ver meu GitHub</a>
            @else
                <a class="ui-button ui-button-primary ui-button-lg" href="#contato">Entrar em contato</a>
            @endif
        </div>
    </section>

    <section id="projetos" aria-label="Projetos">
        @foreach($projects as $project)
            @php($screens = $project->screens())
            <article class="project" style="--project: {{ $project->color ?? '#2c3135' }}; --on-project: {{ $project->textColor() }}; --project-shade: {{ $project->textColor() === '#ffffff' ? '#000000' : '#ffffff' }}">
                <div class="project-head">
                    <h2>{{ $project->title }}</h2>
                    <div class="project-links">
                        @if($project->demo_url)<a class="project-link is-main" href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer">Abrir o projeto<i data-lucide="external-link" class="h-4 w-4"></i></a>@endif
                        @if($project->code_url)<a class="project-link @if(! $project->demo_url) is-main @endif" href="{{ $project->code_url }}" target="_blank" rel="noopener noreferrer">Ver o código<i data-lucide="external-link" class="h-4 w-4"></i></a>@endif
                    </div>
                </div>
                @if($screens)
                    <div class="showcase" data-showcase>
                        <div class="stage">
                            @foreach($screens as $screen)
                                <figure class="screen @if($loop->first) is-active @endif" @if(! $loop->first) aria-hidden="true" @endif>
                                    @if($screen['mobile'] ?? null)<picture><source media="(max-width: 640px)" srcset="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw=="><img class="screen-wide" src="{{ $screen['image'] }}" alt="{{ $project->title }}: {{ $screen['label'] }}" width="1440" height="900" @if(! $loop->parent->first || ! $loop->first) loading="lazy" @endif></picture>@else<img class="screen-wide" src="{{ $screen['image'] }}" alt="{{ $project->title }}: {{ $screen['label'] }}" width="1440" height="900" @if(! $loop->parent->first || ! $loop->first) loading="lazy" @endif>@endif
                                    @if($screen['mobile'] ?? null)<img class="screen-phone" src="{{ $screen['mobile'] }}" alt="{{ $project->title }} no celular: {{ $screen['label'] }}" width="390" height="844" @if(! $loop->first) loading="lazy" @endif>@endif
                                </figure>
                            @endforeach
                        </div>
                        @if(count($screens) > 1)
                            <div class="screen-tabs" role="group" aria-label="Telas do projeto {{ $project->title }}">
                                @foreach($screens as $screen)<button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $screen['label'] }}</button>@endforeach
                            </div>
                        @endif
                    </div>
                @endif
                <div class="project-text">
                    <p class="project-summary">{{ $project->summary }}</p>
                    <p>Feito com {{ collect($project->technologies)->join(', ', ' e ') }}.@if($project->is_demo) Projeto demonstrativo, com dados fictícios.@endif @if($project->note){{ $project->note }}@endif</p>
                </div>
            </article>
        @endforeach
    </section>

    <section id="sobre" class="about wrap">
        <h2>Sobre</h2>
        <div class="about-text">@foreach(preg_split('/\R{2,}/', trim($profile->about ?? '')) as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div>
        @if($skills->isNotEmpty())
            <dl class="skills">
                @foreach($skills->groupBy('category') as $category => $items)
                    <div><dt>{{ $groups[$category] ?? ($category ?: 'Outras') }}</dt><dd>{{ $items->pluck('name')->join(', ') }}</dd></div>
                @endforeach
            </dl>
        @endif
    </section>

    @if($experiences->isNotEmpty())
        <section id="experiencia" class="about wrap">
            <h2>Experiência</h2>
            <ol class="jobs">
                @foreach($experiences as $experience)
                    <li><p>{{ $experience->start_date->format('m/Y') }} a {{ $experience->end_date?->format('m/Y') ?? 'hoje' }}</p><div><h3>{{ $experience->role }}, {{ $experience->company }}</h3><p>{{ $experience->description }}</p></div></li>
                @endforeach
            </ol>
        </section>
    @endif

    <section id="contato" @class(['contact wrap', 'is-links' => $static ?? false])>
        <div>
            <h2>Contato</h2>
            @unless($static ?? false)<p>Conte o que você precisa.</p>@endunless
            <ul>
                @if($profile?->email)<li><a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a></li>@endif
                @if($profile?->github)<li><a href="{{ $profile->github }}" target="_blank" rel="noopener noreferrer">GitHub</a></li>@endif
                @if($profile?->linkedin)<li><a href="{{ $profile->linkedin }}" target="_blank" rel="noopener noreferrer">LinkedIn</a></li>@endif
            </ul>
        </div>
        @unless($static ?? false)
        <form action="{{ route('contact.store') }}#contato" method="post">@csrf
            <input class="hidden" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
            @if(session('success'))<p class="form-note" role="status">{{ session('success') }}</p>@endif
            @if($errors->any())<p class="form-note is-error" role="alert">A mensagem não foi enviada. Confira os campos marcados.</p>@endif
            @foreach([['name', 'Nome', 'text', 'name'], ['email', 'E-mail', 'email', 'email'], ['subject', 'Assunto', 'text', 'off']] as [$field, $label, $type, $autocomplete])
                <label @class(['span-2' => $field === 'subject'])>{{ $label }}<input class="ui-input" type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" required @error($field) aria-invalid="true" @enderror>@error($field)<span class="field-error">{{ $message }}</span>@enderror</label>
            @endforeach
            <label class="span-2">Mensagem<textarea class="ui-input" name="message" rows="6" required @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>@error('message')<span class="field-error">{{ $message }}</span>@enderror</label>
            <button class="ui-button ui-button-primary ui-button-lg" type="submit">Enviar mensagem</button>
        </form>
        @endunless
    </section>
</main>

<footer class="site-footer wrap"><p>© {{ now()->year }} {{ $name }}</p><a href="#inicio">Voltar ao topo</a></footer>
@endsection
