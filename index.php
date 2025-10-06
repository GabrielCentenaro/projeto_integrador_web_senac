<?php
session_start();
// Se não estiver logado, redireciona para login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
?>
<?php include_once("includes/menu.php"); ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Kal-El</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Fundo cinza */
body {
    background-color: #d1d5db;
    font-family: 'Oswald', sans-serif;
    min-height: 100vh;
}

h2 {
    font-weight: bold;
    background: linear-gradient(180deg, #06b6d4, #0e7490);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    
    /* Regras de Centralização Otimizadas */
    display: block; /* Garante que é um bloco */
    width: fit-content; /* Largura igual à do texto */
    margin-left: auto; /* Centraliza o bloco na área disponível */
    margin-right: auto;
    
    /* Outras propriedades */
    text-align: center; 
    margin-bottom: 30px;
    padding: 0; 
}

/* Cards arredondados e animados */
.card {
    background-color: #ffffff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.2);
}

/* Imagem preto e branco, colorido ao hover */
.card img {
    width: 100%;
    height: 420px;
    object-fit: cover;
    filter: grayscale(100%);
    transition: filter 0.5s ease;
}

.card:hover img {
    filter: grayscale(0%);
}

/* Botões arredondados e animados */
.btn {
    border-radius: 25px;
    padding: 8px 20px;
    transition: transform 0.2s, box-shadow 0.2s;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

/* Saiba Mais - gradiente azul-esverdeado */
.btn-primary {
    background: linear-gradient(180deg, #06b6d4, #0e7490);
    color: #fff;
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(180deg, #0e7490, #06b6d4);
}

/* Assistir Trailer - amarelo/laranja */
.btn-warning {
    background-color: #ffc107;
    color: #212529;
    border: none;
}

.btn-warning:hover {
    background-color: #ffb300;
}

/* Fechar - vermelho brilhante */
.btn-danger {
    background-color: #dc3545;
    color: #fff;
    border: none;
}

.btn-danger:hover {
    background-color: #c82333;
}

.like-container {
   display: inline-block;
   margin-left: 8px;
}

/* coração */
.like-checkbox {
   display: none;
}

.like-label {
   font-size: 24px;
   color: #aaa;
   cursor: pointer;
   transition: color 0.3s, transform 0.2s;
   user-select: none;
}

.like-label:hover {
   transform: scale(1.2);
}

.like-checkbox:checked + .like-label {
   color: red;
   transform: scale(1.3);
}
</style>
</head>
<body>

<div class="main-content">
    <div class="container mt-4">
        <div class="card p-4 shadow mb-4">
             <blockquote class="text-center">
            <h1>Bem-vindo, <?= $_SESSION['usuario']; ?>!</h1>
            </blockquote>
             <p class="lead text-center mb-4">
        Aqui, cada dia é único! Nossa vitrine de filmes se transforma, diariamente, para oferecer uma nova experiência. A cada visita, você encontra diferentes títulos selecionados que, vão do clássico ao mais atual, da comédia ao suspense, da ação à fantasia.
    </p>
    
    <blockquote class="text-center">
        <p>“A vida é como uma caixa de chocolates… você nunca sabe o que vai encontrar.”</p>
        <footer>— <cite title="Forrest Gump">Forrest Gump (1994)</cite></footer>
    </blockquote>
    </div>
        
    <h2>Nossa Seleção do Dia</h2>
    <div class="row g-4" id="accordionFilmes">

    <!-- Filme 1 -->
    <div class="col-md-3 mb-3">
        <div class="card">
            <img src="Dia/dia1.jpg" class="card-img-top" alt="Cães de Guerra">
            <div class="card-body text-center">
                <h5 class="card-title">Cães de Guerra</h5>
                <p><strong>Ano:</strong> 2016</p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=RqYwugvG8Po" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like1" class="like-checkbox">
                        <label for="like1" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes1">
                    <p><strong>Classificação:</strong> 16 anos</p>
                     <p><strong>Duração:</strong> 1h 54min</p>
                    <p><strong>Onde Assistir:</strong> Hbo Max</p>
                    <p><strong>Enredo:</strong> Dois jovens empresários fecham um contrato de 300 milhões de dólares com o Pentágono para armar os aliados dos EUA no Afeganistão.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Filme 2 -->
    <div class="col-md-3 mb-3">
        <div class="card">
            <img src="Dia/dia2.jpg" class="card-img-top" alt="Imaculada">
            <div class="card-body text-center">
                <h5 class="card-title">Imaculada</h5>
                <p><strong>Ano:</strong> 2024</p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=Ii9PUSt7oHc" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like2" class="like-checkbox">
                        <label for="like2" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes2">
                    <p><strong>Classificação:</strong> 18 anos</p>
                     <p><strong>Duração:</strong> 1h 41min</p>
                    <p><strong>Onde Assistir:</strong> Apple TV</p>
                    <p><strong>Enredo:</strong> Uma jovem freira engravida misteriosamente e descobre segredos sombrios em um convento isolado na Itália.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Filme 3 -->
    <div class="col-md-3 mb-3">
        <div class="card">
            <img src="Dia/dia5.jpg" class="card-img-top" alt="Dia do Sim">
            <div class="card-body text-center">
                <h5 class="card-title">Forrest Gump: O Contador de Histórias</h5>
                <p><strong>Ano:</strong> 1994</p>
            <div class="d-flex justify-content-center gap-2 mt-2">
                <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhesF">Saiba Mais</button>
                <a href="https://www.youtube.com/watch?v=bLvqoHBptjg" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                <div class="like-container">
                    <input type="checkbox" id="likeF" class="like-checkbox">
                    <label for="likeF" class="like-label">&#10084;</label>
                </div>
            </div>
            <div class="collapse mt-2" id="detalhesF">
                <p><strong>Classificação:</strong> Livre</p>
                 <p><strong>Duração:</strong> 2h 22min</p>
                <p><strong>Onde Assistir:</strong> Netflix</p>
                <p><strong>Enredo:</strong>Mesmo sendo ingênuo, Forrest Gump nunca se sentiu desfavorecido. Graças ao apoio da mãe, ele teve uma vida normal. Seja no campo de futebol como um astro do esporte, lutando no Vietnã ou como capitão de um barco de pesca de camarão, Forrest inspira a todos com seu otimismo. Mas a pessoa que Forrest mais ama pode ser a mais difícil de salvar: seu amor de infância, a doce Jenny.</p>
                <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhesF">Fechar</button>
            </div>
        </div>
    </div>
              </div>

            <!-- Filme 4 -->
            <div class="col-md-3 mb-3">
                <div class="card">
                    <img src="Dia/dia4.jpg" class="card-img-top" alt="Os Pinguins de Madagascar">
                    <div class="card-body text-center">
                        <h5 class="card-title">Os Pinguins de Madagascar</h5>
                        <p><strong>Ano:</strong> 2014</p>
                        <div class="d-flex justify-content-center gap-2 mt-2">
                         <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
                         <a href="https://www.youtube.com/watch?v=CPlAhoaojZ8" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                         <div class="like-container">
                         <input type="checkbox" id="like4" class="like-checkbox">
                         <label for="like4" class="like-label">&#10084;</label>
                         </div>
                         </div>
                        <div class="collapse mt-2" id="detalhes4">
                            <p><strong>Classificação:</strong> Livre</p>
                             <p><strong>Duração:</strong> 1h 32min</p>
                            <p><strong>Onde Assistir:</strong> Prime Video</p>
                            <p><strong>Enredo:</strong> Os valentes pinguins Capitão, Kowalski, Rico e Recruta se unem a uma força de elite, chamada Vento do Norte, para impedir que o vilão Dr. Octavius Brine acabe com os pinguins do mundo todo.</p>
                            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Seleciona todos os checkboxes de 'like'
    const likeCheckboxes = document.querySelectorAll('.like-checkbox');

    likeCheckboxes.forEach(checkbox => {
        const likeId = checkbox.id; // Ex: 'like1', 'like2', etc.

        // 2. Carrega o estado salvo no localStorage
        const isLiked = localStorage.getItem(likeId) === 'true';

        // 3. Se o estado salvo for 'true', marca o checkbox para que o CSS o pinte de vermelho
        if (isLiked) {
            checkbox.checked = true;
        }

        // 4. Adiciona um listener para salvar o novo estado toda vez que o usuário clicar
        checkbox.addEventListener('change', function() {
            // Salva o novo estado (true ou false) no localStorage
            localStorage.setItem(likeId, this.checked);
        });
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>