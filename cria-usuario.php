<?php
declare(strict_types=1);

// 1. Inclui a conexão da sua LOJA
// O $pdo já estará disponível
require_once 'conexao.php';

$email = $argv[1] ?? null;
$password = $argv[2] ?? null;

if ($email === null || $password === null) {
    echo "Erro: Você precisa passar um e-mail e uma senha." . PHP_EOL;
    echo "Exemplo: php cria-usuario.php email@loja.com senha123" . PHP_EOL;
    exit(1);
}

// 2. Usa BCRYPT (o padrão mais compatível)
$hash = password_hash($password, PASSWORD_BCRYPT);

// 3. Insere na tabela 'users' (verifique se o nome da sua tabela é 'users')
$sql = 'INSERT INTO users (email, password) VALUES (?, ?);';
$statement = $pdo->prepare($sql);

try {
    $statement->bindValue(1, $email);
    $statement->bindValue(2, $hash);
    $statement->execute();
    echo "Usuário '$email' criado com SUCESSO na loja!" . PHP_EOL;
} catch (PDOException $e) {
    // Código '23000' é erro de constraint, geralmente e-mail duplicado
    if ($e->getCode() === '23000') {
        echo "Erro: O e-mail '$email' já existe. Tente outro." . PHP_EOL;
    } else {
        echo "Erro ao criar usuário: " . $e->getMessage() . PHP_EOL;
    }
}
