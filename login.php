<?php
declare(strict_types=1);
session_start();

$erro = null; 

// --- PARTE 1: PROCESSAR O LOGIN (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Inclui a conexão (que agora aponta para banco_loja_3d.sqlite)
    require_once 'conexao.php'; 

    $email = $_POST['email'] ?? '';
    $password = $_POST['senha'] ?? '';

    // Busca na tabela 'users' (que o conexao.php garantiu que existe)
    $sql = 'SELECT * FROM users WHERE email = ?;'; 
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $email);
    $stmt->execute();
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifica a senha
    if ($userData && password_verify($password, $userData['password'])) {
        $_SESSION['logado'] = true;
        $_SESSION['email'] = $userData['email']; 
        header("Location: /index.php"); // Manda para a lista de produtos
        exit();
    } else {
        $erro = "E-mail ou senha incorretos!";
    }
}

// --- PARTE 2: SE LOGADO, EXPULSA (GET) ---
if (isset($_SESSION['logado']) && $_SESSION['logado'] === true && $_SERVER['REQUEST_METHOD'] !== 'POST') {
     header('Location: /index.php');
     exit();
}

// --- PARTE 3: MOSTRAR O HTML DO FORMULÁRIO ---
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
    <title>MVC Loja - Login</title>
</head>
<body>
    <header>
        <nav class="cabecalho">
            <a class="logo" href="/index.php"></a>
        </nav>
    </header>

    <main class="container">
        
        <form class="container__formulario" method="POST" action="login.php">
            <h2 class="formulario__titulo">Efetue login</h3>

                <?php if ($erro !== null): ?>
                    <p style="color: red; text-align: center; margin-bottom: 10px;"><?= htmlspecialchars($erro); ?></p>
                <?php endif; ?>

                <div class="formulario__campo">
                    <label class="campo__etiqueta" for="email">E-mail</label>
                    <input name="email" class="campo__etiqueta" required
                        placeholder="Digite seu e-mail" id='email' type="email" />
                </div>
                <div class="formulario__campo">
                    <label class="campo__etiqueta" for="senha">Senha</label>
                    <input type="password" name="senha" class="campo__escrita" required placeholder="Digite sua senha"
                        id='senha' />
                </div>
                <input class="formulario__botao" type="submit" value="Entrar" />
        </form>
    </main>
</body>
</html>

