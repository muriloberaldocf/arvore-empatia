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
    
    <button class="btn btn-custom btn-lg shadow mb-4" data-bs-toggle="modal" data-bs-target="#modalEscrever">
        <i class="fa-solid fa-pen-nib"></i> Plantar uma Mensagem
    </button>

    <div class="arvore-container">
        <div class="copa-frutos" id="copaArvore"></div>
    </div>
    
    <div class="mt-4">
        <button class="btn btn-light btn-sm rounded-pill text-muted shadow-sm px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalApoio">
            <i class="fa-solid fa-heart-pulse text-danger"></i> Precisa de apoio?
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
        <p class="text-muted small italic">Sua voz importa. Que tal mudar o dia de alguém?</p>
        <select id="categoriaMensagem" class="form-select mb-3">
            <option value="geral">Empatia Geral</option>
            <option value="sesi">Visita ao SESI</option>
        </select>
        <button class="btn btn-sm btn-outline-success mb-2 rounded-pill" onclick="gerarMensagem()">Me inspire</button>
        <textarea id="textoMensagem" class="form-control" rows="4"></textarea>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-custom w-100" onclick="salvarMensagem()">Pendurar</button>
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
        <h3 id="leituraMensagem" class="texto-leitura" style="font-size: 1.5rem; font-style: italic;"></h3>
        <div class="d-flex justify-content-center gap-2 mt-4">
            <button id="btnOuvir" class="btn btn-outline-success rounded-pill px-4">Ouvir</button>
            <button id="btnRegar" class="btn btn-outline-info rounded-pill px-4">Regar (<span id="countRegadas">0</span>)</button>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalApoio" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4 text-center">
        <button type="button" class="btn-close-custom" data-bs-dismiss="modal">X</button>
        <i class="fa-solid fa-heart-pulse fa-3x mb-3 text-danger"></i>
        <h4>Rede de Apoio</h4>
        <p>A gente não ensina só conteúdo, a gente cuida de histórias. Se precisar, estamos aqui.</p>
        <a href="tel:188" class="btn btn-danger rounded-pill fw-bold">Ligar para o CVV (188)</a>
    </div>
  </div>
</div>

<footer class="mt-5 text-center text-muted small">
    Projeto Árvore da Empatia © 2026 <a href="admin.php" class="text-muted"><i class="fa-solid fa-lock"></i></a>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>