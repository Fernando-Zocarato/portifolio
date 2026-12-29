// Guarda o carrinho só no navegador de quem visita. Nada é enviado.
(() => {
    const load = () => { try { return JSON.parse(localStorage.getItem('carrinho')) || []; } catch { return []; } };
    const save = items => { try { localStorage.setItem('carrinho', JSON.stringify(items)); } catch { /* navegador sem armazenamento */ } };
    const money = value => value.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });

    function toast(message) {
        document.getElementById('toast')?.remove();
        const box = document.createElement('div');
        box.id = 'toast';
        box.className = 'toast-notification toast-success';
        box.setAttribute('role', 'status');
        box.innerHTML = '<div class="toast-icon"><i class="bi bi-check-circle"></i></div><div class="toast-message"></div><button class="toast-close" aria-label="Fechar">&times;</button>';
        box.querySelector('.toast-message').textContent = message;
        box.querySelector('button').onclick = () => box.remove();
        document.body.append(box);
        setTimeout(() => box.classList.add('show'), 50);
        setTimeout(() => box.remove(), 3600);
    }

    function badge() {
        const link = document.querySelector('nav a[href="/cart"]');
        if (!link) return;
        link.querySelector('.badge')?.remove();
        const count = load().reduce((sum, item) => sum + item.quantity, 0);
        link.setAttribute('aria-label', `Carrinho, ${count} ${count === 1 ? 'item' : 'itens'}`);
        if (count) link.insertAdjacentHTML('beforeend', `<span class="position-absolute translate-middle badge rounded-pill bg-danger" style="top:5px;left:69%">${count}</span>`);
    }

    function cart() {
        const list = document.getElementById('itens');
        if (!list) return;
        const items = load().filter(item => window.PRODUTOS[item.id]);
        list.replaceChildren(...items.map((item, index) => {
            const row = document.createElement('div');
            const product = window.PRODUTOS[item.id];
            row.append(document.getElementById('item').content.cloneNode(true));
            Object.assign(row.querySelector('img'), { src: product.image, alt: product.title });
            const [title, price] = row.querySelectorAll('h6');
            title.textContent = product.title;
            price.textContent = money(product.price * item.quantity);
            const [size, quantity] = row.querySelectorAll('.ms-3 p');
            size.textContent = `Tamanho: ${item.size}`;
            quantity.textContent = `Qtd: ${item.quantity}`;
            row.querySelector('button').setAttribute('aria-label', `Remover ${product.title}`);
            row.querySelector('form').dataset.index = index;
            return row;
        }));
        const total = items.reduce((sum, item) => sum + window.PRODUTOS[item.id].price * item.quantity, 0);
        const summary = document.getElementById('total');
        summary.textContent = items.length ? `Total: ${money(total)}` : 'Seu carrinho está vazio.';
        summary.classList.toggle('vazio', !items.length);
        document.querySelector('form[action="/cart/confirm"]').hidden = !items.length;
    }

    addEventListener('submit', event => {
        event.preventDefault();
        const form = event.target;
        const action = form.getAttribute('action');
        const items = load();
        if (action.startsWith('/cart/add/')) {
            const id = action.split('/').pop();
            const size = form.elements.size.value;
            const same = items.find(item => item.id === id && item.size === size);
            same ? same.quantity++ : items.push({ id, size, quantity: 1 });
            save(items);
            toast('Produto adicionado ao carrinho!');
        } else if (action === '/cart/confirm') {
            save([]);
            toast('Pedido confirmado! É só uma demonstração, nada foi cobrado.');
        } else if (form.dataset.index) {
            items.splice(Number(form.dataset.index), 1);
            save(items);
            toast('Item removido do carrinho.');
        } else if (action === '/login' || action === '/register') {
            location.href = '/';
            return;
        } else {
            toast('Esta é uma demonstração: nada foi enviado.');
        }
        badge();
        cart();
    });

    addEventListener('DOMContentLoaded', () => {
        document.body.insertAdjacentHTML('beforeend', '<div class="aviso-demo">Demonstração com dados fictícios</div>');
        // Ninguém precisa digitar dados pessoais para ver a demonstração.
        document.querySelectorAll('#login input, #email input').forEach(input => {
            input.disabled = true;
            input.placeholder = 'Não precisa preencher';
        });
        document.querySelectorAll('[onclick*="location.href"]').forEach(card => {
            card.tabIndex = 0;
            card.setAttribute('role', 'link');
            card.addEventListener('keydown', event => event.key === 'Enter' && card.click());
        });
        badge();
        cart();
    });
})();
