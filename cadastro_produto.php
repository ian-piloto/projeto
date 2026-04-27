<?php
require_once 'php/db.php';

// Pegar o termo de busca se existir
$busca = "";
if (isset($_GET['busca'])) {
    $busca = $_GET['busca'];
}

// Lógica para cadastrar nova categoria
if (isset($_POST['btn-categoria'])) {
    $nome_cat = $_POST['nome_categoria'];
    if ($nome_cat != "") {
        // Pega o maior ID e soma 1 (estilo junior sem auto_increment se não houver, mas como ativei o auto_increment em tudo, vou usar NULL)
        $pdo->query("INSERT INTO categoria (categoria_nome) VALUES ('$nome_cat')");
        echo "<script>alert('Categoria adicionada!');</script>";
    }
}

// Lógica para cadastrar ou editar
if (isset($_POST['btn-salvar'])) {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $tensao = $_POST['tensao'];
    $dimensao = $_POST['dimensao'];
    $resolucao = $_POST['resolucao'];
    $armazenamento = $_POST['armazenamento'];
    $conectividade = $_POST['conectividade'];
    $estoque_minimo = $_POST['estoque_minimo'];
    $categoria = $_POST['categoria'];

    if ($id == "") {
        // Inserir novo
        $sql = "INSERT INTO produto (produto_nome, produto_marca, produto_modelo, produto_tensao, produto_dimensao, produto_resolucao, produto_armazenamento, produto_conectividade, produto_estoque_minimo, categoria_categoria_id, produto_estoque_atual) 
                VALUES ('$nome', '$marca', '$modelo', '$tensao', '$dimensao', '$resolucao', '$armazenamento', '$conectividade', '$estoque_minimo', '$categoria', '0')";
    } else {
        // Atualizar existente
        $sql = "UPDATE produto SET 
                produto_nome='$nome', produto_marca='$marca', produto_modelo='$modelo', 
                produto_tensao='$tensao', produto_dimensao='$dimensao', produto_resolucao='$resolucao', 
                produto_armazenamento='$armazenamento', produto_conectividade='$conectividade', 
                produto_estoque_minimo='$estoque_minimo', categoria_categoria_id='$categoria' 
                WHERE produto_id=$id";
    }
    
    $pdo->query($sql);
    header("Location: cadastro_produto.php");
}

// Lógica para carregar dados para editar
$id_edit = ""; $nome_edit = ""; $marca_edit = ""; $mod_edit = ""; $ten_edit = ""; 
$dim_edit = ""; $res_edit = ""; $arm_edit = ""; $con_edit = ""; $min_edit = ""; $cat_edit = "";

if (isset($_GET['editar'])) {
    $id_edit = $_GET['editar'];
    $res = $pdo->query("SELECT * FROM produto WHERE produto_id = $id_edit");
    $p_edit = $res->fetch(PDO::FETCH_ASSOC);
    $nome_edit = $p_edit['produto_nome'];
    $marca_edit = $p_edit['produto_marca'];
    $mod_edit = $p_edit['produto_modelo'];
    $ten_edit = $p_edit['produto_tensao'];
    $dim_edit = $p_edit['produto_dimensao'];
    $res_edit = $p_edit['produto_resolucao'];
    $arm_edit = $p_edit['produto_armazenamento'];
    $con_edit = $p_edit['produto_conectividade'];
    $min_edit = $p_edit['produto_estoque_minimo'];
    $cat_edit = $p_edit['categoria_categoria_id'];
}

// Lógica para excluir
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $pdo->query("DELETE FROM produto WHERE produto_id = $id");
    header("Location: cadastro_produto.php");
}

// Buscar produtos para a tabela
$sql = "SELECT p.*, c.categoria_nome FROM produto p JOIN categoria c ON p.categoria_categoria_id = c.categoria_id";
if ($busca != "") {
    $sql = $sql . " WHERE p.produto_nome LIKE '%$busca%'";
}
$resultado = $pdo->query($sql);
$produtos = $resultado->fetchAll(PDO::FETCH_ASSOC);

// Buscar categorias para o select
$res_cat = $pdo->query("SELECT * FROM categoria");
$categorias = $res_cat->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastro Simples</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <a href="index.php">⬅️ Voltar</a>
        <h1>📦 Cadastro de Produtos</h1>

        <form method="POST">
            <h3>📑 Nova Categoria</h3>
            <input type="text" name="nome_categoria" placeholder="Nome da categoria..." required>
            <button type="submit" name="btn-categoria" style="background-color: #27ae60;">Criar Categoria</button>
        </form>

        <hr>

        <form method="POST">
            <h3><?php echo ($id_edit == "" ? "➕ Novo Produto" : "📝 Editar Produto"); ?></h3>
            <input type="hidden" name="id" value="<?php echo $id_edit; ?>">
            
            <label>Nome*:</label>
            <input type="text" name="nome" value="<?php echo $nome_edit; ?>" required>
            
            <label>Marca*:</label>
            <input type="text" name="marca" value="<?php echo $marca_edit; ?>" required>
            
            <label>Modelo:</label>
            <input type="text" name="modelo" value="<?php echo $mod_edit; ?>">
            
            <label>Estoque Mínimo*:</label>
            <input type="number" name="estoque_minimo" value="<?php echo $min_edit; ?>" required>
            
            <label>Categoria:</label>
            <select name="categoria">
                <?php foreach($categorias as $c) { ?>
                    <option value="<?php echo $c['categoria_id']; ?>" <?php if($c['categoria_id'] == $cat_edit) echo "selected"; ?>>
                        <?php echo $c['categoria_nome']; ?>
                    </option>
                <?php } ?>
            </select>
            
            <br><br>
            <button type="submit" name="btn-salvar">Salvar Produto</button>
            <?php if($id_edit != "") { ?>
                <a href="cadastro_produto.php" style="margin-left: 10px; color: grey;">Cancelar</a>
            <?php } ?>
        </form>

        <hr>

        <form method="GET">
            <h3>🔍 Filtrar Produtos</h3>
            <input type="text" name="busca" value="<?php echo $busca; ?>" placeholder="Pesquisar por nome...">
            <button type="submit">Buscar</button>
            <a href="cadastro_produto.php" style="margin-left: 10px;">Limpar</a>
        </form>

        <hr>

        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($produtos as $p) { ?>
                <tr>
                    <td><?php echo $p['produto_id']; ?></td>
                    <td><?php echo $p['produto_nome']; ?></td>
                    <td><?php echo $p['categoria_nome']; ?></td>
                    <td>
                        <a href="cadastro_produto.php?editar=<?php echo $p['produto_id']; ?>">Editar</a> | 
                        <a href="cadastro_produto.php?excluir=<?php echo $p['produto_id']; ?>" onclick="return confirm('Excluir?')" style="color: red;">Excluir</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
