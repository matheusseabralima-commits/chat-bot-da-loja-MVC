<?php
// 1. Inclui a conexão com o banco de dados
require_once 'conexao.php';

// 2. Validação: Verifica se um ID foi passado pela URL
if (!isset($_GET['id'])) {
    header("Location: index.php?erro=1"); // Redireciona se não houver ID
    exit();
}

// 3. Limpa e valida o ID recebido
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// 4. Se o ID não for um número válido, redireciona
if ($id === false) {
    header("Location: index.php?erro=2"); // Redireciona se o ID for inválido
    exit();
}

// 5. Prepara e executa o comando SQL para deletar (com segurança)
$sql = "DELETE FROM transformers WHERE id = ?;";
$statement = $pdo->prepare($sql);
$statement->bindValue(1, $id, PDO::PARAM_INT);

// 6. Redireciona de volta para o index, informando se deu certo ou errado
if ($statement->execute()) {
    header("Location: index.php?sucesso=1"); // Sucesso ao deletar
} else {
    header("Location: index.php?erro=3"); // Erro ao deletar
}
exit();
?>