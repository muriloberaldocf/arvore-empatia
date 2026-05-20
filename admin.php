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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Moderação</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="css/style.css?v=6" rel="stylesheet">
    <style>
        body { display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-box { padding: 40px; width: 90%; max-width: 400px; text-align: center; }
    </style>
    <script>
        const temaSalvo = localStorage.getItem('temaArv') || 'light';
        document.documentElement.setAttribute('data-bs-theme', temaSalvo);
        
        function toggleTheme() {
            let currentTheme = document.documentElement.getAttribute('data-bs-theme');
            let newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('temaArv', newTheme);
            const icon = document.getElementById('themeIcon');
            if (icon) icon.className = newTheme === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        }
    </script>
</head>
<body>
    <button id="btnTheme" class="btn shadow-sm" style="position: fixed; top: 20px; right: 20px; width: 45px; height: 45px; border-radius: 50%; z-index: 1050; border: 1px solid var(--glass-border); background: var(--glass-bg); color: var(--text-primary); transition: all 0.3s;" onclick="toggleTheme()" aria-label="Alternar Tema">
        <i class="fa-solid fa-moon" id="themeIcon"></i>
    </button>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const icon = document.getElementById('themeIcon');
            if (icon) icon.className = (document.documentElement.getAttribute('data-bs-theme') === 'dark') ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        });
    </script>
    <div class="login-box glass-content">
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Moderação - Árvore da Empatia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="css/style.css?v=6" rel="stylesheet">
    <style>
        .header-admin { background: linear-gradient(135deg, #1eb36b 0%, #148b52 100%); color: white; padding: 20px 0; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .table-container { background: var(--glass-bg); border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); backdrop-filter: blur(8px); padding: 15px; border: 1px solid var(--glass-border); color: var(--text-primary); }
    </style>
    <script>
        const temaSalvo = localStorage.getItem('temaArv') || 'light';
        document.documentElement.setAttribute('data-bs-theme', temaSalvo);
    </script>
</head>
<body>

<button id="btnTheme" class="btn shadow-sm" style="position: fixed; top: 20px; right: 20px; width: 45px; height: 45px; border-radius: 50%; z-index: 1050; border: 1px solid var(--glass-border); background: var(--glass-bg); color: var(--text-primary); transition: all 0.3s;" onclick="toggleTheme()" aria-label="Alternar Tema">
    <i class="fa-solid fa-moon" id="themeIcon"></i>
</button>

<div class="header-admin mb-4">
    <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
        <h2 class="m-0"><i class="fa-solid fa-list-check"></i> Moderação</h2>
        <div>
            <a href="index.php" class="btn btn-light me-2">Ver Árvore</a>
            <a href="?logout=1" class="btn btn-danger">Sair</a>
        </div>
    </div>
</div>

<div class="container mt-4">

    <!-- Formulario Fruto Dourado -->
    <div class="table-container mb-4 p-3 p-md-4 text-center" style="background: rgba(255, 215, 0, 0.05); border-color: rgba(255, 215, 0, 0.3);">
        <h5 style="color: #d4af37;"><i class="fa-solid fa-crown"></i> Plantar Fruto Dourado (Moderador)</h5>
        <div class="d-flex flex-column flex-md-row gap-2 justify-content-center mt-3">
            <input type="text" id="msgOuro" class="form-control" placeholder="Mensagem especial da moderação..." style="width: 100%; max-width: 500px; margin: 0 auto; border-color: #d4af37;">
            <button class="btn btn-warning fw-bold text-white shadow-sm px-4" onclick="salvarOuro()" style="background: linear-gradient(135deg, #FFD700 0%, #d4af37 100%); border: none;">Plantar</button>
        </div>
    </div>

    <div class="table-container table-responsive">
        <table class="table table-hover align-middle bg-transparent mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th style="min-width: 250px;">Mensagem</th>
                    <th style="min-width: 120px;">Data</th>
                    <th class="text-center">Ação</th>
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

    function salvarOuro() {
        const msg = document.getElementById('msgOuro').value;
        if (!msg.trim()) return;
        
        fetch('back/api.php?acao=salvar_ouro', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ mensagem: msg })
        }).then(res => res.json()).then(data => {
            if (data.sucesso) {
                document.getElementById('msgOuro').value = '';
                carregarTabela();
                alert("Fruto dourado plantado com sucesso! Ele já está brilhando na árvore.");
            }
        });
    }

    function toggleTheme() {
        let currentTheme = document.documentElement.getAttribute('data-bs-theme');
        let newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('temaArv', newTheme);
        const icon = document.getElementById('themeIcon');
        if (icon) icon.className = newTheme === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }

    document.addEventListener("DOMContentLoaded", () => {
        const icon = document.getElementById('themeIcon');
        if (icon) icon.className = (document.documentElement.getAttribute('data-bs-theme') === 'dark') ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    });
</script>
</body>
</html>