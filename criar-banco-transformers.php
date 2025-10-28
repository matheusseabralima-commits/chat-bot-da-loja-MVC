<?php
// Define o nome do arquivo do banco de dados para a loja 3D
$dbPath = __DIR__ . '/banco_loja_3d.sqlite';

try {
    // Conecta ao banco de dados da loja
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Comando para CRIAR A TABELA "produtos" (se não existir)
    //    Com as colunas corretas: id, nome, preco, imagem_url
    $pdo->exec('CREATE TABLE IF NOT EXISTS produtos (
        id INTEGER PRIMARY KEY AUTOINCREMENT, 
        nome TEXT NOT NULL, 
        preco REAL NOT NULL, 
        imagem_url TEXT NOT NULL 
    );');

    echo "Tabela 'produtos' verificada/criada com sucesso!<br>";

    // 2. Limpa a tabela antes de inserir para evitar duplicatas
    $pdo->exec('DELETE FROM produtos;');
    echo "Limpando dados antigos da tabela 'produtos'...<br>";

    // 3. Prepara o comando INSERT para a tabela 'produtos'
    //    Usar "prepare" é mais seguro e eficiente.
    $insertSql = 'INSERT INTO produtos (nome, preco, imagem_url) VALUES (?, ?, ?);';
    $statement = $pdo->prepare($insertSql);

    // --- Inserindo os 10 produtos ---

    $statement->execute(['Polvo Articulado 3D', 39.90, 'img/polvo.webp']);
    echo "Polvo Articulado 3D inserido!<br>";

    $statement->execute(['Tubarão Articulado 3D', 49.90, 'img/tubarao.jpeg']);
    echo "Tubarão Articulado 3D inserido!<br>";

    $statement->execute(['Crocodilo Roxo Articulado', 45.00, 'img/crocodilo.webp']);
    echo "Crocodilo Roxo Articulado inserido!<br>";

    $statement->execute(['Vaso Decorativo Baby Groot', 59.90, 'img/groot.jpg']);
    echo "Vaso Decorativo Baby Groot inserido!<br>";

    $statement->execute(['Filamento PLA Premium (Várias Cores)', 99.90, 'img/filamento.jpeg']);
    echo "Filamento PLA Premium inserido!<br>";

    $statement->execute(['Kit Decoração Geek (TARDIS + Torre)', 120.00, 'img/kit-geek.jpg']);
    echo "Kit Decoração Geek inserido!<br>";

    $statement->execute(['Beserker Action Figure', 149.90, 'img/beserker.webp']);
    echo "Beserker Action Figure inserido!<br>";

    $statement->execute(['Mini Dummy 13 Articulado', 89.90, 'img/minidummy.webp']);
    echo "Mini Dummy 13 Articulado inserido!<br>";

    $statement->execute(['Boneco Magnético Articulado', 99.50, 'img/shopping.webp']);
    echo "Boneco Magnético Articulado inserido!<br>";

    $statement->execute(['Futura GT Concept Car', 215.00, 'img/carro-futura.jpg']);
    echo "Futura GT Concept Car inserido!<br>";


    echo "<h2>Banco de dados da loja populado com sucesso!</h2>";


} catch (PDOException $e) {
    die("Erro ao executar o script: " . $e->getMessage());
}
?>