import './bootstrap';
import '@fontsource-variable/schibsted-grotesk/wght.css';
import {
    createIcons,
    ExternalLink,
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

createIcons({
    icons: {
        ExternalLink,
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
