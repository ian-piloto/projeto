<?php
require_once 'php/db.php';
session_start();

// Usuário logado (para registrar na movimentação)
$id_usuario = $_SESSION['usuario_id'];

$mensagem_alerta = "";

// Lógica para registrar movimentação
if (isset($_POST['btn-movimentar'])) {
    $id_prod = $_POST['produto'];
    $qtd = $_POST['quantidade'];
    $tipo = $_POST['tipo']; // 1 = Entrada, 0 = Saída
    $data = $_POST['data'];

    // Pegar estoque atual e mínimo
    $res = $pdo->query("SELECT produto_estoque_atual, produto_estoque_minimo, produto_nome FROM produto WHERE produto_id = $id_prod");
    $prod_info = $res->fetch(PDO::FETCH_ASSOC);

    // Se o produto não for encontrado, para o processamento
    if (!$prod_info) {
        echo "<script>alert('Erro: Produto não encontrado! Atualize a página e tente novamente.'); window.location='gestao_estoque.php';</script>";
        exit();
    }

    $estoque_atual = (int)$prod_info['produto_estoque_atual'];
    $estoque_minimo = (int)$prod_info['produto_estoque_minimo'];

    if ($tipo == 1) {
        $novo_estoque = $estoque_atual + $qtd;
    } else {
        // Impedir estoque negativo
        if ($qtd > $estoque_atual) {
            echo "<script>alert('Erro: Quantidade de saída maior que o estoque disponível ($estoque_atual)!'); window.location='gestao_estoque.php';</script>";
            exit();
        }

        $novo_estoque = $estoque_atual - $qtd;
        // Verificação automática de estoque mínimo (Item 7.1.4)
        if ($novo_estoque < $estoque_minimo) {
            $mensagem_alerta = "ALERTA: Estoque do produto " . htmlspecialchars($prod_info['produto_nome']) . " ficou abaixo do mínimo ($estoque_minimo)!";
        }
    }

    // Atualizar tabela de produto
    $pdo->query("UPDATE produto SET produto_estoque_atual = '$novo_estoque' WHERE produto_id = $id_prod");

    // Registrar no histórico de movimentações (Item 7.1.3)
    $sql_mov = "INSERT INTO movimentacoes (movimentacoes_quantidade, movimentacoes_tipo, movimentacoes_data_hora, usuario_usuario_id, produto_produto_id) 
                VALUES ('$qtd', $tipo, '$data', $id_usuario, $id_prod)";
    $pdo->query($sql_mov);

    if ($mensagem_alerta != "") {
        echo "<script>alert('$mensagem_alerta');</script>";
    } else {
        echo "<script>alert('Movimentação realizada com sucesso!');</script>";
    }
}

// Buscar todos os produtos
$res_p = $pdo->query("SELECT * FROM produto");
$produtos = $res_p->fetchAll(PDO::FETCH_ASSOC);

// ALGORITMO DE ORDENAÇÃO: Bubble Sort (Item 7.1.1)
$n = count($produtos);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        // Comparar nomes em ordem alfabética
        if ($produtos[$j]['produto_nome'] > $produtos[$j + 1]['produto_nome']) {
            $temp = $produtos[$j];
            $produtos[$j] = $produtos[$j+1];
            $produtos[$j+1] = $temp;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestão de Estoque</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <a href="index.php">⬅️ Voltar</a>
        <h1>📉 Gestão de Estoque</h1>

        <form method="POST">
            <h3>📝 Registrar Movimentação</h3>
            
            <label>Produto:</label>
            <select name="produto">
                <?php foreach($produtos as $p) { ?>
                    <option value="<?php echo $p['produto_id']; ?>"><?php echo $p['produto_nome']; ?> (Estoque: <?php echo $p['produto_estoque_atual']; ?>)</option>
                <?php } ?>
            </select>

            <label>Quantidade:</label>
            <input type="number" name="quantidade" required> 
            
            <label>Tipo:</label><br>
            <input type="radio" name="tipo" value="1" checked> Entrada
            <input type="radio" name="tipo" value="0"> Saída <br><br>

            <label>Data:</label>
            <input type="datetime-local" name="data" value="<?php echo date('Y-m-d\TH:i'); ?>" required>

            <button type="submit" name="btn-movimentar">Confirmar Movimentação</button>
        </form>

        <hr>

        <h3>📋 Lista de Produtos (Ordenada por Nome)</h3>
        <table border="1">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Estoque Atual</th>
                    <th>Estoque Mínimo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($produtos as $p) { 
                    $cor_fundo = "";
                    if ($p['produto_estoque_atual'] < $p['produto_estoque_minimo']) {
                        $cor_fundo = "background-color: #ffcccc; color: #b91c1c;"; // Vermelho (Abaixo do mínimo)
                    } elseif ($p['produto_estoque_atual'] == $p['produto_estoque_minimo']) {
                        $cor_fundo = "background-color: #fff9c4; color: #856404;"; // Amarelo (Igual ao mínimo)
                    }
                ?>
                <tr style="<?php echo $cor_fundo; ?>">
                    <td><?php echo $p['produto_nome']; ?></td>
                    <td><strong><?php echo $p['produto_estoque_atual']; ?></strong></td>
                    <td><?php echo $p['produto_estoque_minimo']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
