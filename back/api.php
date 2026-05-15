<?php
require 'conexao.php';
header('Content-Type: application/json');

$acao = $_GET['acao'] ?? '';

if ($acao == 'listar') {
    $stmt = $pdo->query("SELECT * FROM frutos ORDER BY id DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} 
elseif ($acao == 'salvar') {
    $dados = json_decode(file_get_contents('php://input'), true);
    $cat = $dados['categoria'] ?? 'geral';
    
    // Se for SESI, a cor é azul vibrante. Se for geral, sorteia a paleta quente.
    $cor = ($cat === 'sesi') ? '#00BFFF' : ['#FF4B4B', '#FFA500', '#E0218A', '#800080'][rand(0,3)];
    
    $stmt = $pdo->prepare("INSERT INTO frutos (mensagem, cor, categoria, pos_top, pos_left) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([htmlspecialchars($dados['mensagem']), $cor, $cat, rand(10, 80), rand(10, 80)]);
    echo json_encode(['sucesso' => true]);
}
elseif ($acao == 'regar') {
    $dados = json_decode(file_get_contents('php://input'), true);
    $id = intval($dados['id']);
    
    $pdo->prepare("UPDATE frutos SET regadas = regadas + 1 WHERE id = ?")->execute([$id]);
    $res = $pdo->prepare("SELECT regadas FROM frutos WHERE id = ?");
    $res->execute([$id]);
    $total = $res->fetchColumn();
    
    echo json_encode(['sucesso' => true, 'novo_total' => $total]);
}
elseif ($acao == 'excluir') {
    $dados = json_decode(file_get_contents('php://input'), true);
    $pdo->prepare("DELETE FROM frutos WHERE id = ?")->execute([intval($dados['id'])]);
    echo json_encode(['sucesso' => true]);
}
?>