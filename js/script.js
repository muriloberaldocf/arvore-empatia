document.addEventListener("DOMContentLoaded", () => {
    carregarFrutos();
    const modalLer = document.getElementById('modalLer');
    if(modalLer) modalLer.addEventListener('hidden.bs.modal', () => window.speechSynthesis.cancel());
    
    atualizarIconeTema(document.documentElement.getAttribute('data-bs-theme') || 'light');

    // Mostrar modal de boas vindas na primeira visita
    if(!localStorage.getItem('boasVindasVisto') && document.getElementById('modalBoasVindas')) {
        const modalWelcome = new bootstrap.Modal(document.getElementById('modalBoasVindas'));
        modalWelcome.show();
        localStorage.setItem('boasVindasVisto', 'true');
    }
});

function toggleTheme() {
    let currentTheme = document.documentElement.getAttribute('data-bs-theme');
    let newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    document.documentElement.setAttribute('data-bs-theme', newTheme);
    localStorage.setItem('temaArv', newTheme);
    atualizarIconeTema(newTheme);
}

function atualizarIconeTema(theme) {
    const icon = document.getElementById('themeIcon');
    if (icon) {
        icon.className = theme === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }
}

function carregarFrutos() {
    fetch('back/api.php?acao=listar').then(res => res.json()).then(dados => {
        const copa = document.getElementById('copaArvore');
        copa.innerHTML = '';
        dados.forEach(fruto => {
            const div = document.createElement('div');
            div.className = 'fruto';
            if (fruto.categoria === 'ouro') {
                div.classList.add('fruto-ouro');
            }
            div.style.top = fruto.pos_top + '%';
            div.style.left = fruto.pos_left + '%';
            div.style.color = fruto.cor;
            
            // Organic variability
            const randomDuration = 3 + Math.random() * 2; 
            const randomDelay = Math.random() * 2; 
            const randomSize = 28 + Math.random() * 10;
            div.style.animationDuration = `${randomDuration}s`;
            div.style.animationDelay = `-${randomDelay}s`;
            div.style.fontSize = `${randomSize}px`;

            const icones = ['fa-apple-whole', 'fa-leaf', 'fa-seedling', 'fa-clover', 'fa-spa'];
            const faIcon = (fruto.categoria === 'ouro') ? 'fa-star' : icones[fruto.id % icones.length];
            div.innerHTML = `<i class="fa-solid ${faIcon}"></i>`;

            div.onclick = () => prepararLeitura(fruto);
            div.setAttribute('data-bs-toggle', 'modal');
            div.setAttribute('data-bs-target', '#modalLer');
            copa.appendChild(div);
        });
    }).catch(erro => {
        console.error("Erro ao carregar os frutos:", erro);
    });
}

function prepararLeitura(fruto) {
    document.getElementById('leituraMensagem').innerText = `"${fruto.mensagem}"`;
    document.getElementById('countRegadas').innerText = fruto.regadas || 0;

    document.getElementById('btnOuvir').onclick = () => {
        window.speechSynthesis.cancel();
        const fala = new SpeechSynthesisUtterance(fruto.mensagem);
        fala.lang = 'pt-BR';
        window.speechSynthesis.speak(fala);
    };

    const btnRegar = document.getElementById('btnRegar');
    let regados = JSON.parse(localStorage.getItem('frutosRegados') || "[]");

    // Reseta o botão para o estado correto toda vez que o modal abre
    if (regados.includes(fruto.id)) {
        btnRegar.innerHTML = "Já regado hoje 🌿";
        btnRegar.disabled = true;
    } else {
        btnRegar.innerHTML = "Regar 💧";
        btnRegar.disabled = false;
    }

    btnRegar.onclick = () => {
        if (regados.includes(fruto.id)) {
            alert("Você já regou este fruto hoje! 🌿");
            return;
        }

        // Feedback de carregamento (Loading UX)
        btnRegar.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Regando...';
        btnRegar.disabled = true;

        fetch('back/api.php?acao=regar', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: fruto.id })
        }).then(res => res.json()).then(data => {
            document.getElementById('countRegadas').innerText = data.novo_total;
            regados.push(fruto.id);
            localStorage.setItem('frutosRegados', JSON.stringify(regados));
            // Feedback visual
            btnRegar.innerHTML = "Regado com Sucesso! ✨";
            setTimeout(() => carregarFrutos(), 1000); // Recarrega para mostrar que o tempo resetou
        }).catch(() => {
            btnRegar.innerHTML = "Erro ao regar ❌";
            btnRegar.disabled = false;
        });
    };
}

function salvarMensagem() {
    const texto = document.getElementById('textoMensagem').value;
    if (!texto.trim()) return;

    // UX de carregamento ao salvar (Assume que você vai colocar um ID 'btnSalvar' no seu botão do HTML)
    const btnSalvar = document.getElementById('btnSalvar') || document.querySelector('button[onclick="salvarMensagem()"]');
    if (btnSalvar) {
        btnSalvar.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Salvando...';
        btnSalvar.disabled = true;
    }

    fetch('back/api.php?acao=salvar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ mensagem: texto })
    }).then(() => location.reload()).catch(() => alert("Erro ao salvar sua mensagem. Tente novamente."));
}

function gerarMensagem() {
    const frases = [
        "A empatia é ver com os olhos de outro, ouvir com as orelhas de outro e sentir com o coração de outro.",
        "Um pequeno gesto de gentileza pode mudar o dia de alguém.",
        "Sua história importa, e eu estou aqui para te ouvir.",
        "Não estamos sozinhos. Nossa força está no cuidado que temos uns com os outros."
    ];
    document.getElementById('textoMensagem').value = frases[Math.floor(Math.random() * frases.length)];
}