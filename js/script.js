document.addEventListener("DOMContentLoaded", () => {
    carregarFrutos();
    const modalLer = document.getElementById('modalLer');
    modalLer.addEventListener('hidden.bs.modal', () => window.speechSynthesis.cancel());
});

function carregarFrutos() {
    fetch('back/api.php?acao=listar').then(res => res.json()).then(dados => {
        const copa = document.getElementById('copaArvore');
        copa.innerHTML = '';
        dados.forEach(fruto => {
            const div = document.createElement('div');
            div.className = 'fruto';
            div.style.top = fruto.pos_top + '%';
            div.style.left = fruto.pos_left + '%';
            div.style.color = fruto.cor;
            div.innerHTML = '<i class="fa-solid fa-heart"></i>'; // Todos são empatia

            div.onclick = () => prepararLeitura(fruto);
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
            // Feedback visual
            btnRegar.innerHTML = "Regado com Sucesso!";
            setTimeout(() => carregarFrutos(), 1000); // Recarrega para mostrar que o tempo resetou
        });
    };
}

function salvarMensagem() {
    const texto = document.getElementById('textoMensagem').value;
    if (!texto.trim()) return;
    fetch('back/api.php?acao=salvar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ mensagem: texto })
    }).then(() => location.reload());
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