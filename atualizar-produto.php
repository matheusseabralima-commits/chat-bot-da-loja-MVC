<?php
session_start();
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: /login.php'); 
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Pega TODOS os dados do formulário
    $id = $_POST['id'] ?? null;
    $nome = $_POST['nome'] ?? null;
    $preco = $_POST['preco'] ?? null;
    $image_path = $_POST['imagem'] ?? null; 

    // 2. Validação
    if (!$id || !$nome || !$preco || !$image_path) {
        echo "Erro: Todos os campos são obrigatórios.";
        exit();
    }

    // 3. Conecta ao banco
    require_once 'conexao.php';

    try {
        // 4. Prepara o SQL para ATUALIZAR (UPDATE)
        $sql = 'UPDATE produtos SET nome = ?, preco = ?, image_path = ? WHERE id = ?;';
        $stmt = $pdo->prepare($sql);
        
        $stmt->bindValue(1, $nome);
        $stmt->bindValue(2, floatval($preco)); 
        $stmt->bindValue(3, $image_path);
        $stmt->bindValue(4, $id); // O ID vai no 'WHERE'

        // 5. Executa e redireciona
        if ($stmt->execute()) {
            header('Location: /index.php');
            exit();
        }

    } catch (PDOException $e) {
        echo "Erro ao atualizar o produto: " . $e->getMessage();
        exit();
    }

} else {
    header('Location: /index.php');
    exit();
}
?>
