<?php

// Inicia a sessão para poder manipular as variáveis de sessão.
session_start();

// Limpa todas as variáveis da sessão.
$_SESSION = array();

// Se a sessão ainda estiver ativa, a destrói completamente.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// Redireciona o usuário para a página de login.
header("Location: login.php");
exit;
?>