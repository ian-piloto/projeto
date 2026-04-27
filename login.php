<?php
session_start();

// Se já estiver logado, vai direto para a index
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gestão de Estoque</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container center-card">
        <h1>Benvindo!</h1>
        <p>Acesse sua conta para gerenciar o estoque</p>

        <?php if (isset($_GET['erro'])): ?>
            <p class="alert-error">E-mail ou senha incorretos.</p>
        <?php endif; ?>

        <form action="php/auth.php" method="POST">
            <label for="email">E-mail:</label>
            <input type="email" name="email" id="email" required>

            <label for="senha">Senha:</label>
            <input type="password" name="senha" id="senha" required>

            <button type="submit">Entrar no Sistema</button>
        </form>
    </div>
</body>
</html>
