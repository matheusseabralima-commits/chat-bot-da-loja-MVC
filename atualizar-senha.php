<?php
declare(strict_types=1);

// Este script DEVE ser rodado do terminal:
// php atualizar-senha.php email@exemplo.com novasenha123

// Inclui a conexão (que vai se conectar ao banco_loja_3d.sqlite)
require_once 'conexao.php';

$email = $argv[1] ?? null;
$newPassword = $argv[2] ?? null;

if ($email === null || $newPassword === null) {
    echo "Erro: Você precisa passar um e-mail e uma NOVA senha." . PHP_EOL;
    echo "Exemplo: php atualizar-senha.php email@teste.com novasenha123" . PHP_EOL;
    exit(1);
}

// Criptografa a NOVA senha
$hash = password_hash($newPassword, PASSWORD_BCRYPT);

// Atualiza a senha no banco
$sql = 'UPDATE users SET password = ? WHERE email = ?;';

$statement = $pdo->prepare($sql);
$statement->bindValue(1, $hash);
$statement->bindValue(2, $email);
$statement->execute();

// Verifica se alguma linha foi realmente atualizada
$rowCount = $statement->rowCount();

if ($rowCount > 0) {
    echo "Senha do usuário '$email' atualizada com SUCESSO no banco 'banco_loja_3d.sqlite'!" . PHP_EOL;
} else {
    echo "Nenhum usuário encontrado com o e-mail '$email'. Nenhuma senha foi alterada." . PHP_EOL;
}
?>

