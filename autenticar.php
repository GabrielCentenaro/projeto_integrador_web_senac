<?php
session_start();
include_once(__DIR__ . "/includes/conexao.php");
include_once(__DIR__ . "/includes/classes/Usuario.php");

$usuarioObj = new Usuario($conexao);

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $user = $usuarioObj->autenticar($email, $senha);

    if (!$user) {
        header("Location: login.php?error=usuario_nao_encontrado");  
        exit;
    }

    // A partir daqui, o usuário foi autenticado com sucesso
    // Salva as informações do usuário na sessão
    $_SESSION['usuario'] = $user['nome'];
    $_SESSION['usuario_id'] = $user['idUsuario'];

    // Redireciona o usuário para a página inicial (index.php)
    header("Location: index.php");
    exit;
}
?>