<?php
session_start();
include_once(__DIR__ . "/includes/conexao.php");
include_once(__DIR__ . "/includes/classes/Usuario.php");

$msg = "";
$usuarioObj = new Usuario($conexao);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Verifica se email já existe
    $sql = "SELECT idUsuario FROM usuarios WHERE email=?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $msg = "<div class='alert alert-danger'>Email já cadastrado!</div>";
    } else {
        if ($usuarioObj->cadastrar($nome, $email, $senha)) {
            header("Location: login.php?cadastro_ok=1");
            exit;
        } else {
            $msg = "<div class='alert alert-danger'>Erro ao cadastrar!</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro Usuário</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #f0f4ff;
    display: flex;
}

/* Sidebar */
.sidebar {
    width: 200px;
    background: linear-gradient(180deg, #06b6d4, #0e7490);
    color: white;
    min-height: 100vh;
    padding-top: 20px;
    position: fixed;
}

.sidebar .logo {
    font-size: 1.6rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 25px;
    text-shadow: 1px 1px 5px rgba(0,0,0,0.3);
}

.sidebar .nav-link {
    color: white;
    font-weight: 500;
    padding: 10px 15px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 4px 8px;
    transition: all 0.3s ease;
    text-decoration: none;
    background: rgba(255,255,255,0.05);
}

.sidebar .nav-link:hover {
    background: rgba(255,255,255,0.3);
    transform: translateX(5px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

/* Conteúdo principal */
.main-content {
    margin-left: 200px;
    width: calc(100% - 200px);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

/* Cartão de Cadastro */
.card {
    max-width: 400px;
    width: 100%;
    border-radius: 20px;
    padding: 40px;  
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);  
    background: #fff;
    border: none;
}

.card h2 {
    font-weight: 800;
    font-size: 2.1rem;
    text-align: center;
    margin-bottom: 30px;
    color: #1f2937;
}

.form-control {
    border-radius: 12px;
    padding: 14px 15px;  
    border: 1px solid #ccc;
    margin-bottom: 20px;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #06b6d4;  
    box-shadow: 0 0 0 0.25rem rgba(6, 182, 212, 0.35);  
}

.btn-primary {
    background: linear-gradient(90deg, #06b6d4, #0e7490);  
    border: none;
    border-radius: 12px;
    padding: 14px;  
    font-weight: 700;
    color: #fff;
    transition: all 0.3s ease;
    margin-top: 15px;
    text-transform: uppercase;
}

.btn-primary:hover {
    transform: translateY(-2px);  
    box-shadow: 0 10px 20px rgba(6, 182, 212, 0.5);  
    filter: brightness(1.1);  
}

.btn-link {
    font-size: 0.95rem;
    text-decoration: none;
    color: #0e7490;
    font-weight: 600;
    transition: color 0.3s;
    margin-top: 10px;
    display: block;
}

.btn-link:hover {
    color: #06b6d4;
    text-decoration: underline;
}

.alert {
    border-radius: 10px;
    font-weight: 600;
    padding: 10px 15px;
    font-size: 0.95rem;
    margin-bottom: 20px !important;
}
.alert-danger {
    background-color: #fcebeb;
    color: #c0392b;
    border: 1px solid #f5b7b1;
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="logo">Kal-El Filmes</div>
    <a class="nav-link" href="index.php"><i class="bi bi-house-fill"></i> Início</a>
    <a class="nav-link" href="cadastrar_usuario.php"><i class="bi bi-person-plus-fill"></i> Usuário</a>
    <hr style="border-color: rgba(255,255,255,0.4); margin: 8px 15px;"> <a class="nav-link" href="comedia.php"><i class="bi bi-emoji-smile-fill"></i> Comédia</a>
    <a class="nav-link" href="acao.php"><i class="bi bi-lightning-fill"></i> Ação</a>
    <a class="nav-link" href="romance.php"><i class="bi bi-heart-fill"></i> Romance</a>
    <a class="nav-link" href="kungfu.php"><i class="bi bi-hand-thumbs-up-fill"></i> Kung Fu</a>
    
    <a class="nav-link" href="terror.php"><i class="bi bi-moon-stars-fill"></i> Terror</a> 
    
    <a class="nav-link" href="animacao.php"><i class="bi bi-play-btn-fill"></i> Animação</a>
    <a class="nav-link" href="ficcao.php"><i class="bi bi-robot"></i> Ficção</a>
    <a class="nav-link" href="musical.php"><i class="bi bi-music-note-beamed"></i> Musical</a>
    
    <a class="nav-link" href="drama.php"><i class="bi bi-camera-reels-fill"></i> Drama</a> 
    
    <a class="nav-link" href="misterio.php"><i class="bi bi-question-diamond-fill"></i> Mistério</a> 
    
    <a class="nav-link" href="oscar.php"><i class="bi bi-trophy-fill"></i> Oscar</a>
    
    <a class="nav-link" href="cult.php"><i class="bi bi-brightness-high-fill"></i> Cult</a>
    
    <hr style="border-color: rgba(255,255,255,0.4); margin: 8px 15px;"> <a class="nav-link" href="filme_2025.php"><i class="bi bi-rocket-fill"></i> Futuros Lançamentos</a>
    
    <a class="nav-link" href="contato.php"><i class="bi bi-envelope-fill"></i> Contato</a>
    <a class="nav-link" href="sair.php"><i class="bi bi-door-open-fill"></i> Sair</a>
</div>

<div class="main-content">
    <div class="card">
        <h2>Cadastrar Usuário</h2>
        <?= $msg ?>
        <form method="post">
            <input type="text" name="nome" class="form-control" placeholder="Nome Completo" required>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <input type="password" name="senha" class="form-control" placeholder="Senha" required>
            <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
            <a href="login.php" class="btn btn-link w-100">Voltar ao Login</a>
        </form>
    </div>
</div>

</body>
</html>