<?php
// Arquivo para fazer o logout (destruir a sessão)
session_start();

// Limpa todas as variáveis da sessão
$_SESSION = [];

// Destrói a sessão
session_destroy();

// Redireciona para o login.php (que mostrará o formulário)
header('Location: /login.php');
exit();
?>