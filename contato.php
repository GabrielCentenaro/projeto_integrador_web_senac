<?php
// O include_once("includes/menu.php"); FOI REMOVIDO DAQUI
// E substituído pelo código HTML/CSS completo do menu abaixo.

include_once("includes/conexao.php");
include_once("includes/classes/Contato.php");

$contato = new Contato($conexao);
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome      = $_POST['nome'];
    $email     = $_POST['email'];
    $filme     = $_POST['filme'];
    $descricao = $_POST['descricao'];

    // Enviar para o banco
    if ($contato->enviar($nome, $email, $filme, $descricao)) {
        $msg = "<div class='alert alert-success text-center'>Mensagem enviada com sucesso!</div>";
    } else {
        $msg = "<div class='alert alert-danger text-center'>Erro ao enviar a mensagem.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contato - Kal-El Filmes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
/* ---------------------------------------------------- */
/* === CSS DO MENU (Incluído para a página de contato) === */
/* ---------------------------------------------------- */
body {
    font-family: 'Oswald', sans-serif;
    background-color: #d1d5db; /* Cor de fundo da página de contato */
    margin: 0;
    display: flex; /* Necessário para posicionar o menu e o conteúdo */
}

/* Sidebar - Início */
.sidebar {
    width: 220px;
    background: linear-gradient(180deg, #06b6d4, #0e7490);
    color: white;
    height: 100vh;
    padding-top: 20px;
    position: fixed;
    overflow-y: auto; 
    padding-bottom: 20px;
}

/* Oculta a barra de rolagem */
.sidebar { scrollbar-width: none; }
.sidebar::-webkit-scrollbar { display: none; width: 0; }

.sidebar .logo {
    font-size: 1.6rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 30px;
    text-shadow: 1px 1px 5px rgba(0,0,0,0.3);
}

.sidebar .nav-link {
    color: white;
    font-weight: 500;
    padding: 12px 20px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 5px 10px;
    transition: all 0.3s ease;
    text-decoration: none;
    background: rgba(255,255,255,0.05);
}

.sidebar .nav-link:hover {
    background: rgba(255,255,255,0.3);
    transform: translateX(5px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

/* Ajuste de Margem para o Conteúdo Principal (CRÍTICO) */
.main-content {
    /* Corresponde à largura do sidebar (220px) */
    margin-left: 220px; 
    padding: 30px;
    flex: 1;
    min-height: 100vh; /* Garante que o fundo cinza ocupe a tela toda */
}

/* ---------------------------------------------------- */
/* === CSS DO FORMULÁRIO DE CONTATO === */
/* ---------------------------------------------------- */

/* Container do card - Renomeado de .content para .form-container para evitar conflito */
.form-container { 
    flex-grow: 1;
    padding: 50px 20px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    margin-top: 20px;
}

/* Card arredondado */
.card {
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    border: none;
    max-width: 600px;
    width: 100%;
    background: #fff;
    padding: 0;
}

/* Cabeçalho com gradiente azul-esverdeado */
.card-header {
    background: linear-gradient(180deg, #06b6d4, #0e7490);
    color: white;
    text-align: center;
    padding: 20px;
    border-radius: 20px 20px 0 0;
    font-weight: 600;
    font-size: 1.3rem;
}

/* Corpo do formulário */
.card-body {
    padding: 30px;
    color: #000;
}

.card-body .form-control {
    background: #f8f9fa;
    color: #000;
}

.card-body .form-label {
    color: #000;
}

/* Botão Enviar com gradiente azul-esverdeado */
.btn-primary {
    background: linear-gradient(180deg, #06b6d4, #0e7490);
    border: none;
    color: #fff;
    border-radius: 25px;
    padding: 10px 20px;
    width: 100%;
    transition: transform 0.2s, box-shadow 0.2s;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

/* Rodapé azul escuro */
.card-footer {
    background: linear-gradient(180deg, #06b6d4, #0e7490);
    color: white;
    text-align: center;
    padding: 20px;
    border-radius: 0 0 20px 20px;
}

.card-footer h5 {
    color: white;
    margin-bottom: 10px;
}

.card-footer ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.card-footer ul li {
    color: white;
    margin-bottom: 5px;
}

.card-footer ul li a {
    color: white !important;
    text-decoration: none;
}
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">Kal-El Filmes</div>
    
    <a class="nav-link" href="index.php"><i class="bi bi-house-fill"></i> Início</a>
    <a class="nav-link" href="cadastrar_usuario.php"><i class="bi bi-person-plus-fill"></i> Usuário</a>
    
    <hr style="border-color: rgba(255,255,255,0.4); margin: 15px 10px;">

    <a class="nav-link" href="comedia.php"><i class="bi bi-emoji-smile-fill"></i> Comédia</a>
    <a class="nav-link" href="acao.php"><i class="bi bi-lightning-fill"></i> Ação</a>
    <a class="nav-link" href="romance.php"><i class="bi bi-heart-fill"></i> Romance</a>
    <a class="nav-link" href="kungfu.php"><i class="bi bi-hand-thumbs-up-fill"></i> Kung Fu</a>
    <a class="nav-link" href="terror.php"><i class="bi bi-mask"></i> Terror</a>
    <a class="nav-link" href="animacao.php"><i class="bi bi-play-btn-fill"></i> Animação</a>
    <a class="nav-link" href="ficcao.php"><i class="bi bi-robot"></i> Ficção</a>
    <a class="nav-link" href="musical.php"><i class="bi bi-music-note-beamed"></i> Musical</a>
    <a class="nav-link" href="drama.php"><i class="bi bi-camera-reels"></i> Drama</a>
    <a class="nav-link" href="misterio.php"><i class="bi bi-question-diamond"></i> Mistério</a>
    <a class="nav-link" href="oscar.php"><i class="bi bi-trophy"></i> Oscar</a>
    <a class="nav-link" href="cult.php"><i class="bi bi-brightness-high"></i> Cult</a>
    
    <hr style="border-color: rgba(255,255,255,0.4); margin: 15px 10px;">

    <a class="nav-link" href="filme_2025.php"><i class="bi bi-rocket-fill"></i> Futuros Lançamentos </a>
    <a class="nav-link" href="contato.php"><i class="bi bi-envelope-fill"></i> Contato</a>
    <a class="nav-link" href="sair.php"><i class="bi bi-door-open-fill"></i> Sair</a>
</div>
<div class="main-content">
    <div class="form-container">
        <div class="card p-4">
            <div class="card-header text-center">
                Fale Conosco
            </div>

            <div class="card-body">
                <?= $msg ?>

                <p class="text-center">Quer saber mais sobre algum filme? Preencha o formulário abaixo ou use nossas redes sociais!</p>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" class="form-control" placeholder="Seu nome" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control" placeholder="Seu e-mail" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nome do Filme</label>
                        <input type="text" name="filme" class="form-control" placeholder="Nome do filme" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control" rows="3" placeholder="Descrição do filme" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Enviar</button>
                </form>
            </div>

            <div class="card-footer">
                <h5>Outras formas de contato</h5>
                <ul class="list-unstyled mb-0">
                    <li>WhatsApp: <a href="https://wa.me/5544999502106" target="_blank">(44) 99950-2106</a></li>
                    <li>Instagram: <a href="https://instagram.com/gacentenaro68" target="_blank">@gacentenaro68</a></li>
                    <li>E-mail: <a href="mailto:gacentenaro2003@gmail.com">gacentenaro2003@gmail.com</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>