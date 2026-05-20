<?php
require 'conexao.php';
header('Content-Type: application/json');

$acao = $_GET['acao'] ?? '';

if ($acao == 'listar') {
    // SÓ MOSTRA FRUTOS REGADOS NAS ÚLTIMAS 24 HORAS
    $stmt = $pdo->query("SELECT * FROM frutos WHERE ultima_regada > NOW() - INTERVAL 1 DAY ORDER BY id DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} 
elseif ($acao == 'salvar') {
    $dados = json_decode(file_get_contents('php://input'), true);
    $mensagem = htmlspecialchars($dados['mensagem']);
    
    // Todos os frutos agora são corações de cores variadas
    $cores = ['#FF4B4B', '#FFA500', '#E0218A', '#800080', '#4B0082'];
    $cor = $cores[array_rand($cores)];

    $stmt = $pdo->prepare("INSERT INTO frutos (mensagem, cor, categoria, pos_top, pos_left, ultima_regada) VALUES (?, ?, 'geral', ?, ?, CURRENT_TIMESTAMP)");
    $stmt->execute([$mensagem, $cor, rand(5, 80), rand(5, 85)]);
    echo json_encode(['sucesso' => true]);
}
elseif ($acao == 'salvar_ouro') {
    $dados = json_decode(file_get_contents('php://input'), true);
    $mensagem = htmlspecialchars($dados['mensagem']);
    $cor = '#FFD700'; // Dourado
    
    $stmt = $pdo->prepare("INSERT INTO frutos (mensagem, cor, categoria, pos_top, pos_left, ultima_regada) VALUES (?, ?, 'ouro', ?, ?, CURRENT_TIMESTAMP)");
    $stmt->execute([$mensagem, $cor, rand(5, 80), rand(5, 85)]);
    echo json_encode(['sucesso' => true]);
}
elseif ($acao == 'regar') {
    $dados = json_decode(file_get_contents('php://input'), true);
    $id = intval($dados['id']);
    
    // AO REGAR: Aumenta o contador E reseta o tempo de sobrevivência (ultima_regada)
    $stmt = $pdo->prepare("UPDATE frutos SET regadas = regadas + 1, ultima_regada = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([$id]);
    
    $res = $pdo->prepare("SELECT regadas FROM frutos WHERE id = ?");
    $res->execute([$id]);
    echo json_encode(['sucesso' => true, 'novo_total' => $res->fetchColumn()]);
}
?>