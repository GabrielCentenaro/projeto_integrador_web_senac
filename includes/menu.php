<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kal-El</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
    body {
        font-family: 'Oswald', sans-serif;
        background: #f0f4ff;
        margin: 0;
        display: flex;
    }

    /* Sidebar - Início */
    .sidebar {
        width: 220px;
        background: linear-gradient(180deg, #06b6d4, #0e7490);
        color: white;
        /* Garante que o sidebar ocupe toda a altura da viewport */
        height: 100vh;
        padding-top: 20px;
        position: fixed;
        /* Permite a rolagem */
        overflow-y: auto; 
        /* Ajusta o padding inferior para não cortar o último item */
        padding-bottom: 20px;
    }

    /* 1. Oculta a barra de rolagem no Firefox */
    .sidebar {
        scrollbar-width: none;
    }
    
    /* 2. Oculta a barra de rolagem em Chrome, Safari e Edge (WebKit) */
    .sidebar::-webkit-scrollbar {
        display: none;
        width: 0;
    }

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

    /* Conteúdo principal */
    .main-content {
        margin-left: 220px;
        padding: 30px;
        flex: 1;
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

</body>
</html>