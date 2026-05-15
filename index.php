<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Árvore da Empatia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

<div class="container text-center mt-4">
    <h1 class="titulo-principal"><i class="fa-solid fa-leaf"></i> Árvore da Empatia</h1>
    <p class="lead text-muted mb-4">Mantenha a árvore viva: frutos que não são regados em 24h acabam caindo.</p>
    
    <button class="btn btn-custom btn-lg shadow mb-4" data-bs-toggle="modal" data-bs-target="#modalEscrever">
        <i class="fa-solid fa-pen-nib"></i> Plantar uma Mensagem
    </button>

    <div class="arvore-container">
        <div class="copa-frutos" id="copaArvore"></div>
    </div>
    
    <div class="mt-4">
        <button class="btn btn-light btn-sm rounded-pill text-muted shadow-sm px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalApoio">
            <i class="fa-solid fa-heart-pulse text-danger"></i> Rede de Apoio
        </button>
    </div>
</div>

<div class="modal fade" id="modalEscrever" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content shadow-lg">
      <button type="button" class="btn-close-custom" data-bs-dismiss="modal">X</button>
      <div class="modal-header header-modal-escrever text-white">
        <h5 class="modal-title">Cultive sua mensagem</h5>
      </div>
      <div class="modal-body p-4 text-start">
        <p class="mb-3" style="color: #6c757d; font-style: italic; font-size: 0.95rem;">
            Plante palavras de carinho e apoio. Lembre-se: alguém precisará regar sua mensagem para ela continuar na árvore!
        </p>
        <div class="d-flex justify-content-between mb-2">
            <label class="fw-bold small">Sua mensagem de empatia:</label>
            <button class="btn btn-sm btn-outline-success rounded-pill" onclick="gerarMensagem()"><i class="fa-solid fa-lightbulb"></i> Me inspire</button>
        </div>
        <textarea id="textoMensagem" class="form-control" rows="5" placeholder="Escreva aqui..."></textarea>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-custom w-100" onclick="salvarMensagem()">Pendurar na Árvore</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalLer" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>