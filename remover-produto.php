<?php
session_start();
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: /login.php'); 
    exit();
}

// 1. Pegar o ID da URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: /index.php');
    exit();
}

// 2. Conecta ao banco
require_once 'conexao.php';

try {
    // 3. Prepara o SQL para DELETAR
    $sql = 'DELETE FROM produtos WHERE id = ?;';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $id);
    
    // 4. Executa e redireciona
    if ($stmt->execute()) {
        header('Location: /index.php');
        exit();
    }

} catch (PDOException $e) {
    echo "Erro ao remover o produto: " . $e->getMessage();
    exit();
}
?>
