<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Árvore da Empatia - Um espaço para cultivar palavras de carinho e apoio.">
    <title>Árvore da Empatia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="css/style.css?v=9" rel="stylesheet">
    <script>
        const temaSalvo = localStorage.getItem('temaArv') || 'light';
        document.documentElement.setAttribute('data-bs-theme', temaSalvo);
    </script>
</head>
<body>

<!-- Botão Tema -->
<button id="btnTheme" class="btn shadow-sm" style="position: fixed; top: 20px; right: 20px; width: 45px; height: 45px; border-radius: 50%; z-index: 1050; border: 1px solid var(--glass-border); background: var(--glass-bg); color: var(--text-primary); transition: all 0.3s;" onclick="toggleTheme()" aria-label="Alternar Tema">
    <i class="fa-solid fa-moon" id="themeIcon"></i>
</button>

<main class="container text-center mt-2 d-flex flex-column align-items-center justify-content-center" style="height: 100vh;">
    <h1 class="titulo-principal mb-2">
        <a href="admin.php" class="admin-secret-link"><i class="fa-solid fa-leaf"></i></a> 
        Árvore da Empatia
    </h1>
    <p class="lead text-muted mb-3" style="font-size: 1rem;">Mantenha a árvore viva: frutos não regados em 24h caem.</p>
    
    <button class="btn btn-custom shadow mb-2" data-bs-toggle="modal" data-bs-target="#modalEscrever">
        <i class="fa-solid fa-pen-nib"></i> Plantar uma Mensagem
    </button>

    <div class="arvore-container">
        <div class="copa-frutos" id="copaArvore"></div>
    </div>
    
    <div class="mt-2">
        <button class="btn btn-light btn-sm rounded-pill text-muted shadow-sm px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalApoio" style="background: var(--glass-bg); border: 1px solid var(--glass-border);">
            <i class="fa-solid fa-heart-pulse text-danger"></i> Rede de Apoio
        </button>
    </div>
</main>

<!-- Modal de Boas Vindas -->
<div class="modal fade glass-modal" id="modalBoasVindas" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content glass-content shadow-lg border-0 text-center p-4">
      <h3 class="mb-3" style="color: var(--title-color); font-weight: 800;"><i class="fa-solid fa-seedling"></i> Bem-vindo!</h3>
      <p style="color: var(--text-primary); font-size: 1.1rem; line-height: 1.6;">
        A <strong>Árvore da Empatia</strong> é um espaço seguro criado para espalhar carinho e esperança.<br><br>
        <strong>Como funciona:</strong><br>
        🌱 Plante a sua própria mensagem na árvore.<br>
        💧 Leia e "regue" os frutos de outras pessoas.<br>
        🍂 Frutos não regados por 24h acabam caindo.
      </p>
      <button class="btn btn-custom w-100 rounded-pill mt-3" data-bs-dismiss="modal">Entendi, vamos lá!</button>
    </div>
  </div>
</div>

<div class="modal fade glass-modal" id="modalEscrever" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content glass-content shadow-lg">
      <button type="button" class="btn-close-custom" data-bs-dismiss="modal">X</button>
      <div class="modal-header header-modal-escrever text-white border-0">
        <h5 class="modal-title"><i class="fa-solid fa-seedling"></i> Cultive sua mensagem</h5>
      </div>
      <div class="modal-body p-4 text-start">
        <p class="mb-3 modal-description">
            Plante palavras de carinho e apoio. Lembre-se: alguém precisará regar sua mensagem para ela continuar na árvore!
        </p>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="fw-bold small">Sua mensagem de empatia:</label>
            <button class="btn btn-sm btn-outline-success rounded-pill" onclick="gerarMensagem()"><i class="fa-solid fa-lightbulb"></i> Me inspire</button>
        </div>
        <textarea id="textoMensagem" class="form-control" rows="5" placeholder="Escreva aqui..."></textarea>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-custom w-100" id="btnSalvar" onclick="salvarMensagem()">Pendurar na Árvore</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade glass-modal" id="modalLer" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content glass-content shadow-lg">
      <button type="button" class="btn-close-custom" data-bs-dismiss="modal">X</button>
      <div class="modal-body text-center p-5">
        <i class="fa-solid fa-quote-left fa-2x mb-3 text-success"></i>
        <h3 id="leituraMensagem" class="texto-leitura"></h3>
        <div class="d-flex justify-content-center gap-2 mt-4">
            <button id="btnOuvir" class="btn btn-outline-success rounded-pill px-4">Ouvir</button>
            <button id="btnRegar" class="btn btn-outline-info rounded-pill px-4">Regar e Cuidar</button>
        </div>
        <p class="text-muted small mt-3"><i class="fa-solid fa-droplet"></i> Este fruto foi regado <span id="countRegadas">0</span> vezes.</p>
      </div>
    </div>
  </div>
</div>

<!-- Modal Rede de Apoio -->
<div class="modal fade glass-modal" id="modalApoio" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content glass-content shadow-lg">
      <button type="button" class="btn-close-custom" data-bs-dismiss="modal">X</button>
      <div class="modal-body text-center p-5">
        <i class="fa-solid fa-heart-pulse fa-3x mb-3" style="color: #ff4b4b;"></i>
        <h3 class="texto-leitura mb-3" style="font-size: 1.8rem;">Você não está sozinho</h3>
        <p class="text-muted mb-4" style="font-size: 1rem;">Se as coisas estiverem difíceis, existem pessoas dispostas a te ouvir agora mesmo, de forma anônima e gratuita.</p>
        <div class="d-flex flex-column gap-3 mt-2">
            <a href="tel:188" class="btn btn-danger rounded-pill px-4 py-3 fw-bold shadow-sm" style="background-color: #ff4b4b; border: none;">
                <i class="fa-solid fa-phone"></i> Ligar para o CVV (188)
            </a>
            <a href="https://www.cvv.org.br/chat/" target="_blank" class="btn btn-outline-danger rounded-pill px-4 py-2 fw-bold">
                <i class="fa-solid fa-comments"></i> Acessar Chat Online
            </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Botão Camuflado Admin -->
<a href="admin.php" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; color: var(--text-primary); opacity: 0.15; transition: opacity 0.3s; font-size: 1.2rem;" title="Acesso Restrito" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.15'">
    <i class="fa-solid fa-lock"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js?v=9"></script>
</body>
</html>