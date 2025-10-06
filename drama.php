<?php include_once("includes/menu.php"); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Kal-El</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&display=swap" rel="stylesheet">
<style>
/* Fundo cinza */
body {
    background-color: #d1d5db;
    font-family: 'Oswald', sans-serif;
    min-height: 100vh;
}

/* === NOVO CARD DE CABEÇALHO (Para todas as categorias) === */
.category-header-card {
    background-color: #ffffff;
    border-radius: 15px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    padding: 40px 20px; /* Espaçamento interno */
    margin-bottom: 40px; /* Espaço entre o card e os filmes */
    text-align: center;
}

/* Estilo do Título (Agora é um H1 dentro do card) */
.category-header-card h1 {
    font-weight: bold;
    background: linear-gradient(180deg, #06b6d4, #0e7490);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    
    display: block;
    width: fit-content; 
    margin: 0 auto 10px auto; /* Centraliza o H1 e adiciona espaço abaixo */
    padding: 0;
    font-size: 2.5rem; /* Tamanho maior para destaque */
}

/* Estilo do Texto de Apoio */
.category-header-card p {
    font-size: 1.1rem;
    color: #555;
    max-width: 800px; 
    margin: 0 auto;
}

/* O BLOCO H2 ANTIGO FOI REMOVIDO PARA EVITAR CONFLITO COM O NOVO H1 ACIMA */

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

<div class="container mt-4">
    <div class="category-header-card">
        <h1>Filmes de Drama</h1>
        <p>Histórias profundas e comoventes sobre a condição humana. Prepare-se para ser tocado, por narrativas emocionantes, conflitos que envolvem desde desafios pessoais a grandes eventos históricos.</p>
    </div>
  <div class="row g-4" id="accordionDrama">

    <!-- Filme 1 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Drama posters/drama1.jpg" class="card-img-top" alt="Eu Acredito em Unicórnios">
        <div class="card-body text-center">
          <h5 class="card-title">Eu Acredito em Unicórnios</h5>
          <p><strong>Ano:</strong> 2014</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=LUePyBQssfk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes1">
            <p><b>Classificação:</b> 10 anos</p>
            <p><strong>Duração:</strong> 1h 20m</p>
            <p><b>Onde assistir:</b> youtube</p>
            <p><b>Enredo:</b> Uma adolescente desajeitada escapa para um mundo de fantasia quando seu primeiro relacionamento romântico se torna cada vez mais violento.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 2 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Drama posters/drama2.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Um Laço de Amor</h5>
          <p><strong>Ano:</strong> 2017</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=x7CAjpdRaXU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like2" class="like-checkbox">
          <label for="like2" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes2">
            <p><b>Classificação:</b> 12 anos</p>
            <p><strong>Duração:</strong> 1h 41m</p>
            <p><b>Onde assistir:</b> Disney +</p>
            <p><b>Enredo:</b> Frank, um homem solteiro, cria sozinho sua sobrinha Mary, uma criança-prodígio. A garota se destaca na escola por causa de suas habilidades com a matemática e a avó dela planeja um futuro que pode separá-la do tio.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 3 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Drama posters/drama3.jpg" class="card-img-top" alt="Homem Absorvente">
        <div class="card-body text-center">
          <h5 class="card-title">Homem Absorvente</h5>
          <p><strong>Ano:</strong> 2018</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=-K9ujx8vO_A" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like3" class="like-checkbox">
          <label for="like3" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes3">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 2h 20m</p>
            <p><b>Onde assistir:</b> Netflix</p>
            <p><b>Enredo:</b> Um soldador de um pequeno vilarejo rural do Leste da Índia causa um alvoroço ao tentar revolucionar a fabricação de absorventes para mulheres.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 4 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Drama posters/drama4.jpg" class="card-img-top" alt="De Repente Uma Família">
        <div class="card-body text-center">
          <h5 class="card-title">De Repente Uma Família</h5>
          <p><strong>Ano:</strong> 2018</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=Zew_h-hIQjM" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like4" class="like-checkbox">
          <label for="like4" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes4">
            <p><b>Classificação:</b> 12 anos</p>
            <p><strong>Duração:</strong> 1h 59m</p>
            <p><b>Onde assistir:</b> telecine</p>
            <p><b>Enredo:</b> Pete e Ellie finalmente realizam seu sonho de ter filhos adotando três irmãos, Juan, Lita e Lizzy. No entanto, a tarefa não é tão fácil quanto imaginavam, principalmente quando uma de suas filhas é uma adolescente rebelde.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 5 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Drama posters/drama5.jpg" class="card-img-top" alt="Estrelas Além do Tempo">
        <div class="card-body text-center">
          <h5 class="card-title">Estrelas Além do Tempo</h5>
          <p><strong>Ano:</strong> 2016</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=wx3PVtrU-Os" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like5" class="like-checkbox">
          <label for="like5" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes5">
            <p><b>Classificação:</b> Livre</p>
            <p><strong>Duração:</strong> 2h 07m</p>
            <p><b>Onde assistir:</b> Disney+</p>
            <p><b>Enredo:</b> No auge da corrida espacial travada entre Estados Unidos e União Soviética durante a Guerra Fria, uma equipe de cientistas da Nasa formada exclusivamente por mulheres afro-americanas provou ser o elemento crucial que faltava na equação para a vitória dos Estados Unidos, liderando uma das maiores operações tecnológicas registradas na história norte-americana.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 6 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Drama posters/drama6.jpg" class="card-img-top" alt="Garra de Ferro">
        <div class="card-body text-center">
          <h5 class="card-title">Garra de Ferro</h5>
          <p><strong>Ano:</strong> 2023</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=Wh1CURAMSDI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like6" class="like-checkbox">
          <label for="like6" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes6">
            <p><b>Classificação:</b> 16 anos</p>
            <p><strong>Duração:</strong> 2h 12m</p>
            <p><b>Onde assistir:</b> HBO Max</p>
            <p><b>Enredo:</b> A trajetória conturbada dos inseparáveis irmãos Von Erich, que fizeram história no competitivo mundo da luta livre profissional no início da década de 1980. Dominados pelo que pai, eles colecionam triunfos e tragédias.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 7 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Drama posters/drama7.jpg" class="card-img-top" alt="Sempre ao Seu Lado">
        <div class="card-body text-center">
          <h5 class="card-title">Sempre ao Seu Lado</h5>
          <p><strong>Ano:</strong> 2009</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=UFY8vW5IedY" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like7" class="like-checkbox">
          <label for="like7" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes7">
            <p><b>Classificação:</b> Livre</p>
            <p><strong>Duração:</strong> 1h 33m</p>
            <p><b>Onde assistir:</b> Paramount +</p>
            <p><b>Enredo:</b> Professor universitário encontra na estação de trem um filhote de cachorro da raça akita, conhecida por sua lealdade. O cão passa a acompanhá-lo até a estação de trem e esperar sua volta. Até que um acontecimento inesperado altera sua vida.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 8 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Drama posters/drama8.jpg" class="card-img-top" alt="Histórias Cruzadas">
        <div class="card-body text-center">
          <h5 class="card-title">Histórias Cruzadas</h5>
          <p><strong>Ano:</strong> 2011</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=ZFCd-D0Sqmg" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like8" class="like-checkbox">
          <label for="like8" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes8">
            <p><b>Classificação:</b> 12 anos</p>
            <p><strong>Duração:</strong> 2h 26m</p>
            <p><b>Onde assistir:</b> Disney +</p>
            <p><b>Enredo:</b> Nos anos 60, no Mississippi, Skeeter é uma garota da alta sociedade que retorna determinada a se tornar escritora. Ela começa a entrevistar as mulheres negras da cidade, que deixaram suas vidas para trabalhar na criação dos filhos da elite branca, da qual a própria Skeeter faz parte. Aibileen Clark, a emprega da melhor amiga de Skeeter, é a primeira a conceder uma entrevista. Apesar das críticas, Skeeter e Aibileen continuam trabalhando juntas e, aos poucos, conseguem novas adesões.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 9 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Drama posters/drama9.jpg" class="card-img-top" alt="Mary e Max - Uma Amizade Diferente">
        <div class="card-body text-center">
          <h5 class="card-title">Mary e Max - Uma Amizade Diferente</h5>
          <p><strong>Ano:</strong> 2009</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=p1W_mpSydYI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like9" class="like-checkbox">
          <label for="like9" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes9">
            <p><b>Classificação:</b> 12 anos</p>
            <p><strong>Duração:</strong> 1h 34m</p>
            <p><b>Onde assistir:</b> Prime Video</p>
            <p><b>Enredo:</b> Uma solitária garota australiana e um ancião judeu desenvolvem em Nova Iorque uma amizade por meio de cartas.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 10 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Drama posters/drama10.jpg" class="card-img-top" alt="Invencível">
        <div class="card-body text-center">
          <h5 class="card-title">Invencível</h5>
          <p><strong>Ano:</strong> 2025</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=jwKYJ0maU30" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like10" class="like-checkbox">
          <label for="like10" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes10">
            <p><b>Classificação:</b> 12 anos</p>
            <p><strong>Duração:</strong> 1h 49m</p>
            <p><b>Onde assistir:</b> Prime Video</p>
            <p><b>Enredo:</b> Scott e Teresa descobrem que seu filho, Austin, é autista e tem uma doença óssea frágil. Eles se preocupam com o futuro dele, mas com a fé crescente de Scott e o espírito incrível de Austin, eles encontram alegria, gratidão e coragem.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 11 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Drama posters/drama11.jpg" class="card-img-top" alt="A Lista de Schindler">
        <div class="card-body text-center">
          <h5 class="card-title">A Lista de Schindler</h5>
          <p><strong>Ano:</strong> 1993</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=GAf0nGq_FXQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like11" class="like-checkbox">
          <label for="like11" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes11">
            <p><b>Classificação:</b> 16 anos</p>
            <p><strong>Duração:</strong> 3h 15m</p>
            <p><b>Onde assistir:</b> Prime Video</p>
            <p><b>Enredo:</b> O alemão Oskar Schindler viu na mão de obra judia uma solução barata e viável para lucrar com negócios durante a guerra. Com sua forte influência dentro do partido nazista, foi fácil conseguir as autorizações e abrir uma fábrica. O que poderia parecer uma atitude de um homem não muito bondoso, transformou-se em um dos maiores casos de amor à vida da História, pois este alemão abdicou de toda sua fortuna para salvar a vida de mais de mil judeus em plena luta contra o extermínio alemão.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Fechar</button>
          </div>
        </div>
      </div>
    </div>

   <!-- Filme 12 -->
<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Drama posters/drama12.jpg" class="card-img-top" alt="Vá e Veja">
    <div class="card-body text-center">
      <h5 class="card-title">Vá e Veja</h5>
      <p><strong>Ano:</strong> 1985</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=-2NwA0SrRwQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like12" class="like-checkbox">
          <label for="like12" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes12">
        <p><b>Classificação:</b> 18 anos</p>
        <p><strong>Duração:</strong> 2h 26m</p>
        <p><b>Onde assistir:</b> Prime Video</p>
        <p><b>Enredo:</b> O filme é uma experiência de dor e perda. Considerado selvagem e lírico, confira a trajetória de Florya, um jovem separado de seus comandantes durante a Segunda Guerra Mundial.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Drama posters/drama13.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">A Vida É Bela</h5>
      <p><strong>Ano:</strong> 1997</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=2MPGncRcZwk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like13" class="like-checkbox">
          <label for="like13" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes13">
        <p><b>Classificação:</b> livre </p>
        <p><strong>Duração:</strong> 1h 56m</p>
        <p><b>Onde assistir:</b> Prime Video</p>
        <p><b>Enredo:</b> Durante a Segunda Guerra Mundial na Itália, o judeu Guido e seu filho Giosué são levados para um campo de concentração nazista. Afastado da mulher, ele precisa usar sua imaginação para fazer o menino acreditar que estão participando de uma grande brincadeira, com o intuito de protegê-lo do terror e da violência ao redor.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Drama posters/drama14.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Um Sonho de Liberdade</h5>
      <p><strong>Ano:</strong> 1994</p>
       <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=hx5uhnmITyk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like14" class="like-checkbox">
          <label for="like14" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes14">
        <p><b>Classificação:</b> 16 anos</p>
        <p><strong>Duração:</strong> 2h 22m</p>
        <p><b>Onde assistir:</b> Hbo Max </p>
        <p><b>Enredo:</b> Em 1947, o jovem banqueiro Andy Dufresne é condenado à prisão perpétua pelo assassinato de sua esposa e do amante dela. No entanto, apenas Andy sabe que não cometeu os crimes. Encarcerado em Shawshank, a penitenciária mais rigorosa do estado do Maine, ele faz amizade com Ellis Boyd "Red" Redding, um homem desiludido que está preso há 20 anos.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Drama posters/drama15.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Som da Liberdade</h5>
      <p><strong>Ano:</strong> 2023</p>
       <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=Wx4lSM5o0qY" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like15" class="like-checkbox">
          <label for="like15" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes15">
        <p><b>Classificação:</b> 14 anos</p>
        <p><strong>Duração:</strong> 2h 11m</p>
        <p><b>Onde assistir:</b> Prime Video</p>
        <p><b>Enredo:</b> Um ex-agente federal embarca em uma perigosa missão para salvar uma menina dos cruéis traficantes de crianças. Com o tempo se esgotando, ele viaja pelas profundezas da selva colombiana, colocando sua vida em risco para libertá-la.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Drama posters/drama16.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Os Sonhadores</h5>
      <p><strong>Ano:</strong> 2003</p>
     <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=cHaoi6CPDg8" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like16" class="like-checkbox">
          <label for="like16" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes16">
        <p><b>Classificação:</b> 16 anos</p>
        <p><strong>Duração:</strong> 1h 55m</p>
        <p><b>Onde assistir:</b> Prime Video</p>
        <p><b>Enredo:</b> Em 1968, o jovem Matthew vai estudar em Paris, onde conhece os gêmeos Isabelle e Theo. Os três logo se tornam amigos, dividindo experiências e relacionamentos, enquanto Paris vive a efervescência da revolução estudantil.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Drama posters/drama17.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">...E o Vento Levou</h5>
      <p><strong>Ano:</strong> 1939</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=KxYVSblvWQk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like17" class="like-checkbox">
          <label for="like17" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes17">
        <p><b>Classificação:</b> Livre </p>
        <p><strong>Duração:</strong> 3h 58m</p>
        <p><b>Onde assistir:</b> HboMax </p>
        <p><b>Enredo:</b>Scarlett O'Hara é uma jovem mimada que consegue tudo o que quer. No entanto, algo falta em sua vida: o amor de Ashley Wilkes, um nobre sulista que deve se casar com a sua prima Melanie. Tudo muda quando a Guerra Civil americana explode e Scarlett precisa lutar para sobreviver e manter a fazenda da família.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Drama posters/drama18.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Air: A História por Trás do Logo</h5>
      <p><strong>Ano:</strong> 2023 </p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=Euy4Yu6B3nU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like18" class="like-checkbox">
          <label for="like18" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes18">
        <p><b>Classificação:</b> 12 anos</p>
        <p><strong>Duração:</strong> 1h 52m</p>
        <p><b>Onde assistir:</b> Prime Video</p>
        <p><b>Enredo:</b>Sonny Vaccaro e a Nike buscam o novato no basquete Michael Jordan e criam uma parceria que revoluciona o mundo dos esportes e da cultura contemporânea.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Drama posters/drama19.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Whiplash: Em Busca da Perfeição</h5>
      <p><strong>Ano:</strong> 2014 </p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=7d_jQycdQGo" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like19" class="like-checkbox">
          <label for="like19" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes19">
        <p><b>Classificação:</b> 12 anos</p>
        <p><strong>Duração:</strong> 1h 47m</p>
        <p><b>Onde assistir:</b> HboMax </p>
        <p><b>Enredo:</b>Andrew sonha em ser o melhor baterista de sua geração. Ele chama a atenção do impiedoso mestre do jazz Terence Fletcher, que ultrapassa os limites e transforma seu sonho em uma obsessão, colocando em risco a saúde física e mental do jovem músico.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Drama posters/drama20.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Do Que as Mulheres Gostam</h5>
      <p><strong>Ano:</strong> 2000 </p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=zZKAA5DRF4A" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes20">
        <p><b>Classificação:</b> 14 anos</p>
        <p><strong>Duração:</strong> 2h 07m</p>
        <p><b>Onde assistir:</b> Prime Video</p>
        <p><b>Enredo:</b>Nick Marshall passa a ter uma visão completamente nova da vida após um acidente despertar a habilidade de ler a mente das mulheres. No início, esse talento proporciona a Nick informação demais, mas ele começa a perceber que pode tirar vantagem, especialmente quando se trata de enganar sua nova chefe, Darcy Maguire.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Fechar</button>
      </div>
    </div>
  </div>
</div>


  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const likeCheckboxes = document.querySelectorAll('.like-checkbox');

    likeCheckboxes.forEach(checkbox => {
        const likeId = checkbox.id; // Ex: 'like1', 'like2', etc.

        const isLiked = localStorage.getItem(likeId) === 'true';

        if (isLiked) {
            checkbox.checked = true;
        }
        checkbox.addEventListener('change', function() {
            localStorage.setItem(likeId, this.checked);
        });
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>