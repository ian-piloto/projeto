<?php
session_start();
require_once 'db.php';

// Verifica se os campos foram enviados via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Prepara a consulta para evitar SQL Injection (boa prática!)
    $sql = "SELECT * FROM usuario WHERE usuario_email = :email AND usuario_senha = :senha LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':senha', $senha);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        // Sucesso: Salva os dados na sessão
        $_SESSION['usuario_id'] = $usuario['usuario_id'];
        $_SESSION['usuario_nome'] = $usuario['usuario_nome'];
        $_SESSION['usuario_tipo'] = $usuario['usuario_tipo'];

        // Redireciona para a tela principal
        header("Location: ../index.php");
        exit();
    } else {
        // Erro: Volta para a tela de login com uma mensagem de erro
        header("Location: ../login.php?erro=1");
        exit();
    }
} else {
    // Se alguém tentar acessar esse arquivo direto, redireciona pro login
    header("Location: ../login.php");
    exit();
}
?>
