<?php
session_start();

// Configuração da senha de acesso ao painel
$senha_correta = 'prof123';

// Lógica de Login e Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['senha'])) {
    if ($_POST['senha'] === $senha_correta) {
        $_SESSION['logado'] = true;
    } else {
        $erro = "Senha incorreta!";
    }
}

// Tela de login
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true):
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Moderação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f9f4; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-box { background-color: white; padding: 40px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        .btn-custom { background-color: #2BDB87; color: white; border: none; }
        .btn-custom:hover { background-color: #4CDB66; color: white; }
    </style>
</head>
<body>
    <div class="login-box">
        <h3 class="mb-4" style="color: #2BDB87;"><i class="fa-solid fa-shield-halved"></i> Moderação</h3>
        <?php if(isset($erro)) echo "<div class='alert alert-danger'>$erro</div>"; ?>
        <form method="POST">
            <input type="password" name="senha" class="form-control mb-3" placeholder="Digite a senha" required>
            <button type="submit" class="btn btn-custom w-100">Entrar</button>
        </form>
        <a href="index.php" class="text-muted mt-3 d-block text-decoration-none">← Voltar para a Árvore</a>
    </div>
</body>
</html>
<?php
exit;
endif;
// Tela de administração
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel de Moderação - Árvore da Empatia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f9f4; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .header-admin { background-color: #2BDB87; color: white; padding: 20px 0; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .table { background-color: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="header-admin mb-5">
    <div class="container d-flex justify-content-between align-items-center">
        <h2 class="m-0"><i class="fa-solid fa-list-check"></i> Moderação</h2>
        <div>
            <a href="index.php" class="btn btn-light me-2">Ver Árvore</a>
            <a href="?logout=1" class="btn btn-danger">Sair</a>
        </div>
    </div>
</div>

<div class="container">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="10%">ID</th>
                    <th width="65%">Mensagem</th>
                    <th width="15%">Data</th>
                    <th width="10%" class="text-center">Ação</th>
                </tr>
            </thead>
            <tbody id="tabelaMensagens">
                </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", carregarTabela);

    function carregarTabela() {
        fetch('back/api.php?acao=listar')
            .then(response => response.json())
            .then(dados => {
                const tbody = document.getElementById('tabelaMensagens');
                tbody.innerHTML = '';
                
                if(dados.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Nenhuma mensagem na árvore no momento.</td></tr>';
                    return;
                }

                dados.forEach(fruto => {
                    const dataObj = new Date(fruto.data_envio);
                    const dataFormatada = dataObj.toLocaleDateString('pt-BR') + ' ' + dataObj.toLocaleTimeString('pt-BR', {hour: '2-digit', minute:'2-digit'});

                    tbody.innerHTML += `
                        <tr>
                            <td><strong>#${fruto.id}</strong></td>
                            <td style="font-style: italic;">"${fruto.mensagem}"</td>
                            <td class="text-muted small">${dataFormatada}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-danger" onclick="excluirMensagem(${fruto.id})" title="Apagar">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            });
    }

    function excluirMensagem(id) {
        if (confirm("Tem certeza que deseja apagar esta mensagem da árvore?")) {
            fetch('back/api.php?acao=excluir', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.sucesso) { carregarTabela(); } 
                else { alert("Erro ao excluir."); }
            });
        }
    }
</script>
</body>
</html>