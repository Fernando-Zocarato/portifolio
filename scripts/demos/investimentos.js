// Faz a busca, os gráficos e a carteira funcionarem só no navegador. Nada é enviado.
(() => {
    const load = () => { try { return JSON.parse(localStorage.getItem('ativos')) || []; } catch { return []; } };
    const iso = date => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
    const monthsAgo = count => { const now = new Date(); return iso(new Date(now.getFullYear(), now.getMonth() - count, 5)); };
    const money = value => value.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    // Aceita 25,90, 25.90, 1.250 e 1.250,90.
    const price = text => {
        const clean = text.includes(',') || /^\d{1,3}(\.\d{3})+$/.test(text) ? text.replaceAll('.', '').replace(',', '.') : text;
        return /^\d+(\.\d+)?$/.test(clean) ? Number(clean) : 0;
    };
    // tipo, código, meses atrás, quantidade, preço
    const example = [
        ['acoes', 'AURO3', 5, 40, 28.10], ['fiis', 'GALP11', 5, 10, 108.20], ['acoes', 'PONT4', 4, 60, 25.40], ['bdrs', 'ORBI34', 3, 15, 52.30],
        ['fiis', 'LAJE11', 3, 12, 96.75], ['acoes', 'AURO3', 2, 25, 30.60], ['acoes', 'LUMI4', 1, 20, 51.80], ['fiis', 'GALP11', 1, 6, 111.40],
    ].map(([tipo, ativo, months, quantidade, preco]) => ({ tipo, ativo, data: monthsAgo(months), quantidade, preco }));
    const all = () => [...example, ...load()];
    const sum = items => items.reduce((total, item) => total + item.quantidade * item.preco, 0);
    const group = (items, key) => Object.entries(Object.groupBy ? Object.groupBy(items, key) : items.reduce((map, item) => ((map[key(item)] ??= []).push(item), map), {}));

    window.DEMO = {
        porMes() {
            const start = monthsAgo(6).slice(0, 7);
            let accumulated = sum(all().filter(item => item.data < start));
            return group(all().filter(item => item.data >= start), item => item.data.slice(0, 7)).sort(([a], [b]) => a.localeCompare(b))
                .map(([mes, items]) => ({ mes, total_investido: sum(items), total_acumulado: accumulated += sum(items) }));
        },
        porTipo: () => group(all(), item => item.tipo).map(([tipo, items]) => ({ tipo_de_ativo: { acoes: 'Ações', fiis: 'FIIs', bdrs: 'BDRs' }[tipo], total_investido: sum(items) })),
    };

    function history(code, period) {
        const day = new Date();
        return window.ATIVOS[code].prices.slice(-{ '5d': 5, '1mo': 22, '3mo': 66 }[period]).reverse().map(close => {
            while ([0, 6].includes(day.getDay())) day.setDate(day.getDate() - 1);
            const date = day.getTime() / 1000;
            day.setDate(day.getDate() - 1);
            return { date, close };
        }).reverse();
    }

    // As páginas pedem os dados ao servidor; aqui a resposta sai dos dados de exemplo.
    if (window.jQuery) {
        window.jQuery.ajax = ({ url, data, success }) => {
            const chart = url.match(/\/acoes\/acao\/([^/]+)\/grafico/);
            if (chart) return success({ results: [{ historicalDataPrice: history(chart[1], data.period) }] });
            const text = data.query.toLowerCase();
            const input = document.getElementById('search-input');
            success(Object.entries(window.ATIVOS).filter(([code, item]) => `${code} ${item.name}`.toLowerCase().includes(text)).map(([stock, item]) => ({ stock, type: item.type })));
            window.bootstrap?.Dropdown.getOrCreateInstance(input).show();
        };
    }

    function wallet() {
        const total = document.getElementById('valor-aplicado');
        if (!total) return;
        total.textContent = `R$ ${money(sum(all()))}`;
        document.querySelectorAll('#accordionExample tbody').forEach((body, index) => {
            const type = ['acoes', 'fiis', 'bdrs'][index];
            body.replaceChildren(...group(all().filter(item => item.tipo === type), item => item.ativo).map(([code, items]) => {
                const quantity = items.reduce((count, item) => count + item.quantidade, 0);
                const row = document.createElement('tr');
                [code, quantity, `R$ ${money(sum(items) / quantity)}`, `R$ ${money(sum(items))}`].forEach((text, cell) => {
                    const element = document.createElement(cell ? 'td' : 'th');
                    element.textContent = text;
                    row.append(element);
                });
                return row;
            }));
        });
    }

    addEventListener('submit', event => {
        event.preventDefault();
        const form = event.target;
        if (form.getAttribute('action') !== '/carteira') return void (location.href = '/');
        const value = name => form.elements[name].value.trim();
        const item = { tipo: value('tipo_de_ativo'), ativo: value('ativo').toUpperCase(), data: value('data_de_compra'), quantidade: Number(value('quantidade')), preco: price(value('preco')) };
        form.elements.ativo.setCustomValidity(item.ativo ? '' : 'Digite o código do ativo.');
        form.elements.preco.setCustomValidity(item.preco > 0 ? '' : 'Digite um preço, por exemplo 25,90.');
        form.elements.quantidade.setCustomValidity(Number.isInteger(item.quantidade) && item.quantidade > 0 ? '' : 'Digite pelo menos 1.');
        if (!form.reportValidity()) return;
        try { localStorage.setItem('ativos', JSON.stringify([...load(), item])); sessionStorage.setItem('novo', JSON.stringify([item.ativo, item.tipo])); } catch { /* navegador sem armazenamento */ }
        location.reload();
    });
    // O total do formulário acompanha o que é digitado, com vírgula ou ponto.
    const showTotal = event => {
        event.target.setCustomValidity?.('');
        const total = document.getElementById('valor_total');
        if (total) total.textContent = money(price(document.getElementById('preco').value.trim()) * (Number(document.getElementById('quantidade').value) || 0));
    };
    addEventListener('input', showTotal);
    addEventListener('change', showTotal);

    function prepareForm() {
        const form = document.querySelector('form[action="/carteira"]');
        if (!form) return;
        const { ativo, data_de_compra: date, quantidade, preco } = form.elements;
        document.getElementById('staticBackdrop').addEventListener('shown.bs.modal', () => ativo.focus());
        date.value = date.max = iso(new Date());
        ativo.maxLength = 10;
        preco.maxLength = 12;
        preco.inputMode = 'decimal';
        quantidade.max = 1000000;
        document.getElementById('valor_total').textContent = '0,00';
    }

    // Depois de salvar, confirma o que entrou e abre a lista certa.
    function showSaved() {
        const title = document.querySelector('#ativos > .d-flex');
        if (!title) return;
        const extra = load();
        if (!extra.length) return;
        const bar = document.createElement('div');
        bar.className = 'aviso-ativo mx-3 mb-3';
        const text = document.createElement('span');
        text.setAttribute('role', 'status');
        bar.append(text);
        title.after(bar);
        const clear = document.createElement('button');
        clear.type = 'button';
        clear.textContent = 'Apagar o que adicionei';
        clear.addEventListener('click', () => { localStorage.removeItem('ativos'); location.reload(); });
        bar.append(clear);
        let saved;
        try { saved = JSON.parse(sessionStorage.getItem('novo')); sessionStorage.removeItem('novo'); } catch { /* sem aviso */ }
        text.textContent = saved ? `${saved[0]} foi adicionado à carteira.` : `A carteira inclui ${extra.length === 1 ? 'um ativo que você adicionou' : `${extra.length} ativos que você adicionou`}.`;
        if (!saved) return;
        document.querySelectorAll('#accordionExample .accordion-item').forEach((item, index) => {
            const open = ['acoes', 'fiis', 'bdrs'][index] === saved[1];
            item.querySelector('.accordion-collapse').classList.toggle('show', open);
            item.querySelector('.accordion-button').classList.toggle('collapsed', !open);
            item.querySelector('.accordion-button').setAttribute('aria-expanded', open);
        });
        bar.scrollIntoView({ block: 'center' });
    }

    function prepareSearch() {
        const input = document.getElementById('search-input');
        if (!input) return;
        const list = document.getElementById('search-results');
        list.setAttribute('aria-live', 'polite');
        // Setas e Enter levam aos resultados.
        input.addEventListener('keydown', event => {
            const first = list.querySelector('a');
            if (!first || !['ArrowDown', 'Enter'].includes(event.key)) return;
            event.preventDefault();
            event.key === 'Enter' ? first.click() : first.focus();
        });
    }

    function preparePeriods() {
        const buttons = document.querySelectorAll('.buttons button');
        const mark = () => buttons.forEach(button => button.setAttribute('aria-pressed', button.classList.contains('selected')));
        buttons.forEach(button => button.addEventListener('click', () => setTimeout(mark)));
        setTimeout(mark, 100);
    }

    const chartNames = { 'stock-chart': 'Gráfico da cotação no período escolhido', 'grafico-investimentos': 'Gráfico do valor aplicado e acumulado por mês', 'grafico-pizza': 'Gráfico da divisão entre ações, FIIs e BDRs' };

    // Nos gráficos estreitos, os valores do eixo ficavam cortados.
    function fitCharts() {
        if (!window.echarts) return;
        const { init } = window.echarts;
        window.echarts.init = (box, ...rest) => {
            const chart = init(box, ...rest);
            const grid = box.id === 'stock-chart' ? { top: 20, bottom: 12, left: 4, right: 36, containLabel: true } : box.clientWidth < 700 ? { left: 4, right: 28, containLabel: true } : {};
            chart.setOption({ textStyle: { fontFamily: 'Nunito, sans-serif' }, animation: !matchMedia('(prefers-reduced-motion: reduce)').matches, ...(box.id === 'grafico-pizza' ? {} : { grid }) });
            box.setAttribute('role', 'img');
            box.setAttribute('aria-label', chartNames[box.id]);
            return chart;
        };
    }

    addEventListener('DOMContentLoaded', () => {
        document.body.insertAdjacentHTML('afterbegin', '<div class="aviso-demo">Demonstração: empresas e valores fictícios</div>');
        // Ninguém precisa digitar dados pessoais para ver a demonstração.
        document.querySelectorAll('#formCadastro input:not([type=submit])').forEach(input => {
            input.disabled = true;
            if (input.type !== 'checkbox') input.placeholder = 'Não precisa preencher';
        });
        document.querySelectorAll('[onclick*="location.href"]').forEach(row => {
            // Na tabela, o nome vira link; nos cartões, a linha toda é o link.
            if (row.matches('tr')) {
                const link = document.createElement('a');
                link.href = row.getAttribute('onclick').match(/'(.+)'/)[1];
                link.append(...row.cells[0].childNodes);
                return row.cells[0].append(link);
            }
            row.tabIndex = 0;
            row.setAttribute('role', 'link');
            row.addEventListener('keydown', event => event.key === 'Enter' && row.click());
        });
        addEventListener('resize', () => document.querySelectorAll('[_echarts_instance_]').forEach(box => window.echarts?.getInstanceByDom(box)?.resize()));
        document.querySelectorAll('.ranking-card .card-footer a').forEach(link => link.setAttribute('aria-label', `Ver mais: ${link.closest('.card').querySelector('h3').textContent}`));
        if (location.pathname.startsWith('/carteira')) document.querySelector('.nav-link[href="/carteira"]')?.setAttribute('aria-current', 'page');
        prepareSearch();
        preparePeriods();
        showSaved();
        fitCharts();
        prepareForm();
        wallet();
    });
})();
