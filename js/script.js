document.addEventListener("DOMContentLoaded", () => {
    carregarFrutos();
    
    // Limpa a voz se fechar o modal
    const modalLer = document.getElementById('modalLer');
    modalLer.addEventListener('hidden.bs.modal', () => {
        window.speechSynthesis.cancel();
    });
});

function carregarFrutos() {
    fetch('back/api.php?acao=listar')
    .then(res => res.json())
    .then(dados => {
        const copa = document.getElementById('copaArvore');
        copa.innerHTML = '';
        dados.forEach(fruto => {
            const div = document.createElement('div');
            div.className = 'fruto';
            if (fruto.categoria === 'ouro') div.classList.add('fruto-ouro');
            
            div.style.top = fruto.pos_top + '%';
            div.style.left = fruto.pos_left + '%';
            div.style.color = fruto.cor;
            
            let icone = '<i class="fa-solid fa-heart"></i>';
            if (fruto.categoria === 'ouro') icone = '<i class="fa-solid fa-award"></i>';
            if (fruto.categoria === 'sesi') icone = '<i class="fa-solid fa-star"></i>';
            
            div.innerHTML = icone;

            // ATENÇÃO: Aqui o clique prepara os dados ANTES do modal abrir
            div.onclick = () => {
                prepararLeitura(fruto);
            };

            // Estes atributos forçam o Bootstrap a abrir o modal de leitura
            div.setAttribute('data-bs-toggle', 'modal');
            div.setAttribute('data-bs-target', '#modalLer');

            copa.appendChild(div);
        });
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
    btnRegar.onclick = () => {
        let regados = JSON.parse(localStorage.getItem('frutosRegados') || "[]");
        if (regados.includes(fruto.id)) {
            alert("Você já regou este fruto hoje! 🌿");
            return;
        }
        fetch('back/api.php?acao=regar', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: fruto.id })
        }).then(res => res.json()).then(data => {
            document.getElementById('countRegadas').innerText = data.novo_total;
            regados.push(fruto.id);
            localStorage.setItem('frutosRegados', JSON.stringify(regados));
            fruto.regadas = data.novo_total;
        });
    };
}

function salvarMensagem() {
    const texto = document.getElementById('textoMensagem').value;
    const cat = document.getElementById('categoriaMensagem').value;
    if (!texto.trim()) return;

    fetch('back/api.php?acao=salvar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ mensagem: texto, categoria: cat })
    }).then(() => {
        location.reload(); // Recarrega a página para atualizar a árvore
    });
}

function gerarMensagem() {
    const frases = [
        "A vida é uma travessia constante.",
        "Sua presença torna a escola melhor.",
        "Tudo passa, foque no agora."
    ];
    document.getElementById('textoMensagem').value = frases[Math.floor(Math.random() * frases.length)];
}