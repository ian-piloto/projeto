<?php
// Configurações do banco de dados
$host = 'localhost';
$dbname = 'saep_db';
$username = 'root';
$password = '';

try {
    // Tentativa de conexão usando PDO para maior segurança
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Configura para lançar exceções em caso de erro
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    // Se der erro, mostra na tela de forma simples
    die("Erro ao conectar com o banco de dados: " . $e->getMessage());
}
?>
