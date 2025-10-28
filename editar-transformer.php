<?php
// Este arquivo precisa ter a lógica de busca e atualização
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false) {
    header("Location: index.php");
    exit();
}

// Lógica de ATUALIZAÇÃO (quando o formulário é enviado)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $faction = filter_input(INPUT_POST, 'faction', FILTER_SANITIZE_SPECIAL_CHARS);
    $series = filter_input(INPUT_POST, 'series', FILTER_SANITIZE_SPECIAL_CHARS);
    $idUpdate = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    
    $sql = "UPDATE transformers SET name = :name, faction = :faction, series = :series WHERE id = :id";
    $statement = $pdo->prepare($sql);
    $statement->bindValue(':name', $name);
    $statement->bindValue(':faction', $faction);
    $statement->bindValue(':series', $series);
    $statement->bindValue(':id', $idUpdate, PDO::PARAM_INT);
    
    if ($statement->execute()) {
        header("Location: index.php");
    } else {
        echo "Erro ao atualizar Transformer.";
    }
    exit();
}

// Lógica de BUSCA (para preencher o formulário)
$statement = $pdo->prepare('SELECT * FROM transformers WHERE id = ?;');
$statement->bindValue(1, $id, PDO::PARAM_INT);
$statement->execute();
$transformer = $statement->fetch(PDO::FETCH_ASSOC);

if ($transformer === false) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Editar Transformer</title>
    <link rel="stylesheet" href="./css/reset.css">
    <link rel="stylesheet" href="./css/estilos.css">
    <link rel="stylesheet" href="./css/estilos-form.css">
    <link rel="stylesheet" href="./css/flexbox.css">
    
    <link rel="stylesheet" href="./css/chat-widget.css">
</head>
<body>
    <header>
        <nav class="cabecalho">
            <a class="logo" href="./index.php"></a>
            <h1>Editar Transformer</h1>
        </nav>
    </header>
    <main class="container">
        <form class="container__formulario" method="post">
            <h2 class="formulario__titulo">Editar: <?= htmlspecialchars($transformer['name']) ?></h2>
            <div class="formulario__campo">
                <label class="campo__etiqueta" for="name">Nome</label>
                <input name="name" class="campo__escrita" required value="<?= htmlspecialchars($transformer['name']) ?>" />
            </div>
            <div class="formulario__campo">
                <label class="campo__etiqueta">Facção</label>
                <input type="radio" name="faction" value="Autobot" <?= ($transformer['faction'] == 'Autobot') ? 'checked' : '' ?>> Autobot
                <input type="radio" name="faction" value="Decepticon" <?= ($transformer['faction'] == 'Decepticon') ? 'checked' : '' ?>> Decepticon
            </div>
            <div class="formulario__campo">
                <label class="campo__etiqueta" for="series">Série</label>
                <input name="series" class="campo__escrita" required value="<?= htmlspecialchars($transformer['series']) ?>" />
            </div>
            <input type="hidden" name="id" value="<?= $transformer['id'] ?>">
            <input class="formulario__botao" type="submit" value="Atualizar" />
        </form>
    </main>

    <div class="chat-bubble" id="chat-bubble">
        &#128172; 
    </div>

    <div class="chat-widget-container" id="chat-widget">
        <iframe src="chat-widget.php"></iframe>
    </div>

    <script src="./js/chat-widget.js"></script>

    </body>
</html>