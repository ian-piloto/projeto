<?php
session_start();

// Proteção da página: se não estiver logado, volta pro login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Lógica simples de logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área Logada - Sistema de Estoque</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Menu Principal - Sistema de Gestão de Estoque</h1>
        <p>Bem-vindo, <strong><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></strong>!</p>
        <p>Tipo de Acesso: <strong><?php echo htmlspecialchars($_SESSION['usuario_tipo']); ?></strong></p>
        
        <hr>
        
        <nav>
            <ul>
                <li><a href="cadastro_produto.php">📦 Cadastro de Produto</a></li>
                <li><a href="gestao_estoque.php">📉 Gestão de Estoque</a></li>
                <li><a href="?logout=1" style="color: red;">🚪 Sair (Logout)</a></li>
            </ul>
        </nav>

        <hr>
        
        <p>Selecione uma opção no menu acima para começar.</p>
    </div>
</body>
</html>
