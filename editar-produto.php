<?php
// Proteção de Página
session_start();
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: /login.php'); 
    exit();
}

// 1. Conectar ao banco
require_once 'conexao.php';

// 2. Pegar o ID da URL
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: /index.php');
    exit();
}

// 3. Buscar os dados DESTE produto no banco
try {
    $sql = 'SELECT * FROM produtos WHERE id = ?;';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $id);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        // Se o produto não for encontrado, volta ao index
        header('Location: /index.php');
        exit();
    }

} catch (PDOException $e) {
    echo "Erro ao buscar produto: " . $e->getMessage();
    exit();
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/reset.css">
    <link rel="stylesheet" href="./css/estilos.css">
    <link rel="stylesheet" href="./css/estilos-form.css">
    <link rel="stylesheet" href="./css/flexbox.css">
    <title>Editar Produto</title>
</head>
<body>
    <header>
        <nav class="cabecalho">
            <a class="logo" href="/index.php"></a>
            <div class="cabecalho__icones">
                <a href="fazer-logout.php" class="cabecalho__sair">Sair</a>
            </div>
        </nav>
    </header>

    <main class="container">
        <!-- O formulário envia os dados para 'atualizar-produto.php' -->
        <form class="container__formulario" method="POST" action="atualizar-produto.php">
            
            <!-- Campo Oculto para enviar o ID -->
            <input type="hidden" name="id" value="<?= $product['id']; ?>">

            <h2 class="formulario__titulo">Editar Produto</h2>
            
            <div class="formulario__campo">
                <label class="campo__etiqueta" for="nome">Nome do Produto</label>
                <!-- Preenche o campo com o valor atual do banco -->
                <input name="nome" class="campo__escrita" required placeholder="Ex: Polvo Articulado" id="nome"
                       value="<?= htmlspecialchars($product['nome']); ?>" />
            </div>

            <div class="formulario__campo">
                <label class="campo__etiqueta" for="preco">Preço (R$)</label>
                <!-- Preenche o campo com o valor atual do banco -->
                <input name="preco" class="campo__escrita" required placeholder="Ex: 39.90" id="preco" type="number" step="0.01"
                       value="<?= floatval($product['preco']); ?>" />
            </div>

            <div class="formulario__campo">
                <label class="campo__etiqueta" for="imagem">URL da Imagem</label>
                <!-- Preenche o campo com o valor atual do banco -->
                <input name="imagem" class="campo__escrita" required placeholder="Ex: http://site.com/imagem.png" id="imagem" type="url"
                       value="<?= htmlspecialchars($product['image_path'] ?? ''); ?>" />
            </div>

            <input class="formulario__botao" type="submit" value="Salvar Alterações" />
        </form>
    </main>
</body>
</html>
