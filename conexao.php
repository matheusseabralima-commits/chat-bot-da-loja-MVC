<?php
declare(strict_types=1);

// Caminho para o seu banco de dados
$dbPath = __DIR__ . '/banco_loja_3d.sqlite';

try {
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Garante que a tabela 'users' exista
    $createUsersTableSql = '
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL
        );
    ';
    $pdo->exec($createUsersTableSql);
    
    // Garante que a tabela 'produtos' exista
    $createProductsTableSql = '
        CREATE TABLE IF NOT EXISTS produtos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome TEXT NOT NULL,
            preco REAL NOT NULL
        );
    ';
    $pdo->exec($createProductsTableSql);

    // TENTA adicionar a coluna de imagem à tabela 'produtos'
    // Se a coluna já existir, um erro será gerado, mas nós o
    // ignoramos de forma segura dentro do bloco try/catch.
    try {
        $alterTableSql = 'ALTER TABLE produtos ADD COLUMN image_path TEXT;';
        $pdo->exec($alterTableSql);
    } catch (PDOException $e) {
        // Ignora o erro se for "duplicate column name"
        // Isso significa que a coluna já existe, o que é bom.
        if (strpos($e->getMessage(), 'duplicate column name') === false) {
            // Se for outro erro, exibe
            throw $e;
        }
    }

} catch (PDOException $e) {
    echo "Erro na conexão com o banco de dados: " . $e->getMessage();
    exit();
}
?>

