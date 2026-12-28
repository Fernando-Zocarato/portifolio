import './bootstrap';
import '@fontsource-variable/schibsted-grotesk/wght.css';
import {
    createIcons,
    ExternalLink,
    Languages,
    Moon,
    LogIn,
    LogOut,
    Plus,
    Save,
    Sun,
    Trash2,
} from 'lucide';

const root = document.documentElement;

// A barra do navegador no celular acompanha o tema escolhido.
function paintBrowserBar() {
    const color = getComputedStyle(root).getPropertyValue('--background').trim();
    document.querySelectorAll('meta[name="theme-color"]').forEach(meta => { meta.content = color; });
}

paintBrowserBar();

document.querySelector('#theme-toggle')?.addEventListener('click', () => {
    const dark = !root.classList.contains('dark');
    root.classList.toggle('dark', dark);
    root.style.colorScheme = dark ? 'dark' : 'light';
    paintBrowserBar();
    localStorage.setItem('fz-theme', dark ? 'dark' : 'light');
});

// Cada botão mostra a tela correspondente do projeto.
document.querySelectorAll('[data-showcase]').forEach(showcase => {
    const screens = [...showcase.querySelectorAll('.screen')];
    const tabs = [...showcase.querySelectorAll('.screen-tabs button')];

    tabs.forEach((tab, selected) => tab.addEventListener('click', () => {
        tabs.forEach((item, index) => item.setAttribute('aria-pressed', String(index === selected)));
        screens.forEach((screen, index) => {
            screen.classList.toggle('is-active', index === selected);
            screen.toggleAttribute('aria-hidden', index !== selected);
            if (index !== selected) screen.setAttribute('aria-hidden', 'true');
            screen.querySelectorAll('img').forEach(image => { if (index === selected) image.loading = 'eager'; });
        });
    }));
});

// Projetos: a seção fica parada e cada projeto cobre o anterior conforme a rolagem.
const projects = document.querySelector('.projects');
const cards = [...(projects?.querySelectorAll('.project') ?? [])];
const picker = [...(projects?.querySelectorAll('.project-picker button') ?? [])];
const canPin = matchMedia('(min-width: 960px) and (min-height: 640px) and (prefers-reduced-motion: no-preference)');
let current = -1;

function showProject(selected) {
    if (selected === current) return;
    current = selected;
    cards.forEach((card, index) => {
        card.classList.toggle('is-current', index === selected);
        card.inert = index !== selected;
    });
    picker.forEach((button, index) => button.setAttribute('aria-pressed', String(index === selected)));
}

function followScroll() {
    if (!projects.classList.contains('is-pinned')) return;
    const box = projects.getBoundingClientRect();
    const position = Math.min(1, Math.max(0, -box.top / (box.height - innerHeight))) * (cards.length - 1);
    // Um quarto de tela parado antes e depois de cada troca.
    cards.forEach((card, index) => {
        card.style.setProperty('--shown', Math.min(1, Math.max(0, (position - index + .75) / .5)).toFixed(4));
    });
    cards.forEach((card, index) => card.classList.toggle('is-covered', position - index >= .75));
    showProject(Math.round(position));
}

function setPinned() {
    const pinned = canPin.matches && cards.length > 1;
    projects.classList.toggle('is-pinned', pinned);
    if (pinned) return followScroll();
    current = -1;
    cards.forEach(card => { card.inert = false; });
}

if (projects) {
    let waiting = false;
    addEventListener('scroll', () => {
        if (waiting) return;
        waiting = true;
        requestAnimationFrame(() => { waiting = false; followScroll(); });
    }, { passive: true });
    addEventListener('resize', followScroll);
    canPin.addEventListener('change', setPinned);
    setPinned();
    // A altura da página muda ao fixar: volta ao trecho pedido no endereço.
    if (location.hash === '#contato') document.querySelector('#contato')?.scrollIntoView();

    picker.forEach((button, index) => button.addEventListener('click', () => {
        const box = projects.getBoundingClientRect();
        scrollTo({ top: scrollY + box.top + (box.height - innerHeight) * index / (cards.length - 1) });
    }));
}

// O menu marca a parte da página que está na tela.
const menu = [...document.querySelectorAll('.side nav a')];
const parts = menu.map(link => document.querySelector(link.hash));

function markMenu() {
    const atEnd = innerHeight + scrollY >= root.scrollHeight - 4;
    const here = atEnd ? parts.length - 1 : parts.findLastIndex(part => part?.getBoundingClientRect().top <= innerHeight * .45);
    menu.forEach((link, index) => {
        if (index === Math.max(0, here)) link.setAttribute('aria-current', 'true');
        else link.removeAttribute('aria-current');
    });
}

if (menu.length) {
    addEventListener('scroll', markMenu, { passive: true });
    addEventListener('resize', markMenu);
    markMenu();
}

createIcons({
    icons: {
        ExternalLink,
        Languages,
        Moon,
        LogIn,
        LogOut,
        Plus,
        Save,
        Sun,
        Trash2,
    },
    attrs: {
        'stroke-width': 2,
    },
});
