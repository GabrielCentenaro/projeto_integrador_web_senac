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
        <h1>Filmes Musicais</h1>
        <p>Prepare-se para cantar e dançar! Esta coleção, traz o ritmo e a emoção de histórias contadas através de músicas e coreografias inesquecíveis que vão do clássico da Broadway ao moderno pop.</p>
    </div>
  <div class="row g-4" id="accordionMusical">

    <!-- Filme 1 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical1.jpg" class="card-img-top" alt="Amadeus">
        <div class="card-body text-center">
          <h5 class="card-title">Amadeus</h5>
          <p><strong>Ano:</strong> 1984</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=r7kWQj9FCGY" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes1">
            <p><b>Classificação:</b> livre</p>
            <p><strong>Duração:</strong> 3h 00m</p>
            <p><b>Onde Assistir:</b> youtube </p>
            <p><b>Enredo:</b> Dentro de um manicômio, Amadeus lembra os fatos de três décadas antes, quando o jovem Mozart ganhou a confiança da corte do imperador austríaco Joseph II. Uma lenda urbana se forma sobre a morte de Amadeus Mozart.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 2 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical22.jpg" class="card-img-top" alt="Chicago">
        <div class="card-body text-center">
          <h5 class="card-title">Chicago</h5>
          <p><strong>Ano:</strong> 2002</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes22">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=GiKq9W6iF18" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like2" class="like-checkbox">
          <label for="like2" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes22">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 53m</p>
            <p><b>Onde Assistir:</b> Netflix</p>
            <p><b>Enredo:</b> Velma, a sensação de um clube noturno, assassina seu marido mulherengo. Então Billy Flyn, o advogado mais esperto de Chicago, é o escolhido para defendê-la. A novata cantora Roxie também acaba na prisão por matar seu namorado, e Billy também pega seu caso, transformando tudo em um circo da mídia. Elas aproveitam a repercussão e entram em uma disputa pelo topo do estrelato.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes22">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 3 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical3.jpg" class="card-img-top" alt="Tick, Tick... Boom!">
        <div class="card-body text-center">
          <h5 class="card-title">Tick, Tick... Boom!</h5>
          <p><strong>Ano:</strong> 2021</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=YJserno8tyU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like3" class="like-checkbox">
          <label for="like3" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes3">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 55m</p>
            <p><b>Onde Assistir:</b> Netflix</p>
            <p><b>Enredo:</b> Prestes a completar 30 anos, um compositor promissor lida com o amor, a amizade e a pressão para criar algo incrível antes que o tempo acabe.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 4 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical4.jpg" class="card-img-top" alt="O Rei do Show">
        <div class="card-body text-center">
          <h5 class="card-title">O Rei do Show</h5>
          <p><strong>Ano:</strong> 2017</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=r5R6CVp_JzU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like4" class="like-checkbox">
          <label for="like4" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes4">
            <p><b>Classificação:</b> 10 livre </p>
            <p><strong>Duração:</strong> 1h 45m</p>
            <p><b>Onde Assistir:</b> Disney + </p>
            <p><b>Enredo:</b> P. T. Barnum, um homem que tem uma tendência natural de enganar seu público, decide montar um circo na esperança de ficar famoso. Durante sua saga, ele ainda precisa lidar com uma questão pendente em sua vida: a paixão cega pela cantora Jenny Lind.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 5 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical5.jpg" class="card-img-top" alt="Yesterday - A Trilha do Sucesso">
        <div class="card-body text-center">
          <h5 class="card-title">Yesterday - A Trilha do Sucesso</h5>
          <p><strong>Ano:</strong> 2019</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=H3VeHyedL1U" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like5" class="like-checkbox">
          <label for="like5" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes5">
            <p><b>Classificação:</b> 12 anos</p>
            <p><strong>Duração:</strong> 1h 57m</p>
            <p><b>Onde Assistir:</b> Netflix</p>
            <p><b>Enredo:</b> Depois de sofrer um acidente, um cantor e compositor acorda em uma estranha realidade em que ele é a única pessoa que lembra dos Beatles. Com as músicas de seus ídolos, ele se transforma em um grande sucesso, mas a fama tem seu preço.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 6 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical6.jpg" class="card-img-top" alt="A Noviça Rebelde">
        <div class="card-body text-center">
          <h5 class="card-title">A Noviça Rebelde</h5>
          <p><strong>Ano:</strong> 1965</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=aMMgcAqOYbI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like6" class="like-checkbox">
          <label for="like6" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes6">
            <p><b>Classificação:</b> Livre</p>
            <p><strong>Duração:</strong> 2h 52m</p>
            <p><b>Onde Assistir:</b> Disney +</p>
            <p><b>Enredo:</b> No fim dos anos 30, pouco antes da Segunda Guerra, uma noviça que vive num convento, mas não consegue se adaptar às regras religiosas, vai trabalhar como governanta de um capitão viúvo com sete filhos e leva alegria de novo à casa.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 7 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical7.jpg" class="card-img-top" alt="O Mágico de Oz">
        <div class="card-body text-center">
          <h5 class="card-title">O Mágico de Oz</h5>
          <p><strong>Ano:</strong> 1939</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=H_3T4DGw10U" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like7" class="like-checkbox">
          <label for="like7" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes7">
            <p><b>Classificação:</b> Livre</p>
            <p><strong>Duração:</strong> 1h 42m</p>
            <p><b>Onde Assistir:</b> Hbo Max </p>
            <p><b>Enredo:</b> Dorothy e seu cachorro Totó são levados para a terra mágica de Oz quando um ciclone passa pela fazenda de seus avós no Kansas. Eles viajam em direção à Cidade Esmeralda para encontrar o Mago Oz e no caminho encontram um Espantalho, que precisa de um cérebro, um Homem de Lata sem um coração e um Leão Covarde que quer coragem. O Mago pede ao grupo que tragam a vassoura da Bruxa Malvada do Oeste a fim de ganharem sua juda.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 8 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical8.jpg" class="card-img-top" alt="Cantando na Chuva">
        <div class="card-body text-center">
          <h5 class="card-title">Cantando na Chuva</h5>
          <p><strong>Ano:</strong> 1952</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=F5CVQ5asYtY&t=1s" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like8" class="like-checkbox">
          <label for="like8" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes8">
            <p><b>Classificação:</b> Livre</p>
            <p><strong>Duração:</strong> 1h 43m</p>
            <p><b>Onde Assistir:</b> Hbo Max</p>
            <p><b>Enredo:</b> Don Lockwood e Lina Lamont são estrelas do cinema mudo e agem como um casal pela imprensa. Quando o cinema falado surge, enfrentam um grande desafio, adaptar-se à nova tecnologia para preservar suas carreiras, apesar da voz inadequada de Lina.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 9 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical9.jpg" class="card-img-top" alt="La La Land: Cantando Estações">
        <div class="card-body text-center">
          <h5 class="card-title">La La Land: Cantando Estações</h5>
          <p><strong>Ano:</strong> 2016</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=UD-Cb2yeAPA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like9" class="like-checkbox">
          <label for="like9" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes9">
            <p><b>Classificação:</b> Livre </p>
            <p><strong>Duração:</strong> 2h 08m</p>
            <p><b>Onde Assistir:</b> Prime Video</p>
            <p><b>Enredo:</b> O pianista Sebastian conhece a atriz Mia, e os dois se apaixonam perdidamente. Em busca de oportunidades para suas carreiras na competitiva Los Angeles, os jovens tentam fazer o relacionamento amoroso dar certo, enquanto perseguem fama e sucesso.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 10: A Cor Púrpura -->
<div class="col-md-3">
  <div class="card">
    <img src="Musical posters/musical50.jpg" class="card-img-top" alt="A Cor Púrpura">
    <div class="card-body text-center">
      <h5 class="card-title">A Cor Púrpura</h5>
      <p><strong>Ano:</strong> 1985</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes50">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=_h-efLS7VV4" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like50" class="like-checkbox">
          <label for="like10" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes50">
        <p><b>Classificação:</b> 12 anos</p>
        <p><strong>Duração:</strong> 2h 34m</p>
        <p><b>Onde Assistir:</b> Amazon Prime Video</p>
        <p><b>Enredo:</b> Em uma história comovente baseada no livro de Alice Walker, Celie enfrenta abusos e injustiças no sul dos EUA. Entre sofrimento, amizade e autodescoberta, ela luta por dignidade e liberdade.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
      </div>
    </div>
  </div>
</div>


    <!-- Filme 11 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical33.jpg" class="card-img-top" alt="Mama Mia">
        <div class="card-body text-center">
          <h5 class="card-title">Mama Mia</h5>
          <p><strong>Ano:</strong> 2008</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes33">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=8RBNHdG35WY" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like33" class="like-checkbox">
          <label for="like33" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes33">
            <p><b>Classificação:</b> 10 anos </p>
            <p><strong>Duração:</strong> 1h 48m</p>
            <p><b>Onde Assistir:</b> Prime Video</p>
            <p><b>Enredo:</b> Donna, a proprietária de um hotel nas ilhas gregas, está preparando o casamento de sua filha com a ajuda de duas amigas. Enquanto isso, a noiva Sophie convida três ex-namorados de sua mãe na esperança de conhecer seu verdadeiro pai..</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes33">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical20.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Mamma Mia: Lá Vamos Nós de Novo!</h5>
          <p><strong>Ano:</strong> 2018</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=YClcvscKf3w" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like20" class="like-checkbox">
          <label for="like20" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes20">
            <p><b>Classificação:</b> 10 anos</p>
            <p><strong>Duração:</strong> 1h 54m</p>
            <p><b>Onde Assistir:</b> Apple Tv </p>
            <p><b>Enredo:</b> Ao descobrir que está grávida, Sophie busca inspiração para a maternidade lembrando do passado da mãe. Nos anos 1970, a jovem Donna viveu muitas aventuras com seu grupo musical Donna & The Dynamos, uma parceria com as amigas Tanya e Rosie. Porém, mais do que isso, ela se apaixonou e viveu relacionamentos intensos com três homens bem diferentes: Harry, Sam e Bill.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 13 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical13.jpg">
        <div class="card-body text-centery">
          <h5 class="card-title">Bohemian Rhapsody</h5>
          <p><strong>Ano:</strong> 2018</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=mP0VHJYFOAU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like13" class="like-checkbox">
          <label for="like13" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes13">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 2h 15m</p>
            <p><b>Onde Assistir:</b> Disney + </p>
            <p><b>Enredo:</b> Freddie Mercury, Brian May, Roger Taylor e John Deacon formam a banda de rock Queen em 1970. Quando o estilo de vida agitado de Mercury começa a sair de controle, o grupo precisa encontrar uma forma de lidar com o sucesso e os excessos de seu líder.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical14.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Wonka</h5>
          <p><strong>Ano:</strong> 2023</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=-6hA1BxpdRk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like14" class="like-checkbox">
          <label for="like14" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes14">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 56m</p>
            <p><b>Onde Assistir:</b> Prime Video </p>
            <p><b>Enredo:</b> Antes de se tornar o dono da maior fábrica de chocolate do mundo, o jovem Willy Wonka, cheio de ideias e determinação, embarca em uma aventura para espalhar alegria através de suas criações. Enfrentando inúmeros obstáculos e oposição, ele conhece os fiéis assistentes Oompa-Loompas, que o ajudam a superar todas as probabilidades. Wonka descobre que as melhores coisas da vida começam com um sonho.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical15.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">A Bela e a Fera</h5>
          <p><strong>Ano:</strong> 1991</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=MZsYDpafGTY" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like15" class="like-checkbox">
          <label for="like15" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes15">
            <p><b>Classificação:</b> livre</p>
            <p><strong>Duração:</strong> 1h 27m</p>
            <p><b>Onde Assistir:</b> Disney + </p>
            <p><b>Enredo:</b> A jovem Bela está cansada da vida provinciana de uma pequena cidade francesa, onde vive também o galã Gastón que, apesar de derreter corações, não consegue conquistá-la com seu jeito grosseiro. Maurice, o pai de Bela, viaja para expor uma de suas invenções e acaba preso em um castelo onde vive uma temível Fera, que precisa encontrar o verdadeiro amor e ser correspondido para quebrar um feitiço e voltar a ser príncipe. Em troca da liberdade do pai, Bela aceita ficar presa no castelo para sempre.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical16.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Wicked</h5>
          <p><strong>Ano:</strong> 2024</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=6COmYeLsz4c" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like16" class="like-checkbox">
          <label for="like16" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes16">
            <p><b>Classificação:</b> 10 anos</p>
            <p><strong>Duração:</strong> 2h 40m</p>
            <p><b>Onde Assistir:</b> Prime Video </p>
            <p><b>Enredo:</b> Na Terra de Oz, uma jovem chamada Elphaba forma uma improvável amizade com uma estudante popular chamada Glinda. Após um encontro com o Mágico de Oz, o relacionamento delas logo chega a uma encruzilhada.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical17.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">O Fantasma da Ópera</h5>
          <p><strong>Ano:</strong> 1925 </p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=HYvbaILyc2s" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like17" class="like-checkbox">
          <label for="like17" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes17">
            <p><b>Classificação:</b> Livre </p>
            <p><strong>Duração:</strong> 1h 33m</p>
            <p><b>Onde Assistir:</b> YouTube </p>
            <p><b>Enredo:</b>Um compositor louco e desfigurado busca o amor em uma adorável jovem cantora de ópera.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical18.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Sing - Quem Canta Seus Males Espanta</h5>
          <p><strong>Ano:</strong> 2016 </p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=IMvAtnq4q28" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like18" class="like-checkbox">
          <label for="like18" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes18">
            <p><b>Classificação:</b> Livre </p>
            <p><strong>Duração:</strong> 1h 50m</p>
            <p><b>Onde Assistir:</b> Prime Video </p>
            <p><b>Enredo:</b>Buster é um coala empolgado que decide criar uma competição de canto para aumentar os rendimentos de seu antigo teatro.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical19.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Sing 2</h5>
          <p><strong>Ano:</strong> 2021 </p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=EPZu5MA2uqI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like19" class="like-checkbox">
          <label for="like19" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes19">
            <p><b>Classificação:</b> Livre </p>
            <p><strong>Duração:</strong> 1h 50m</p>
            <p><b>Onde Assistir:</b> Prime Video </p>
            <p><b>Enredo:</b>Na glamourosa cidade de Redshore, Buster Moon e a galera enfrentam seus medos, fazem novos amigos e superam seus limites em uma jornada para convencer o recluso astro Clay Calloway a subir aos palcos novamente.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <img src="Musical posters/musical21.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">A Escolha Perfeita</h5>
          <p><strong>Ano:</strong> 2012 </p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes21">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=XOwBS2s_S_w" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like21" class="like-checkbox">
          <label for="like21" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes21">
            <p><b>Classificação:</b> 12 anos</p>
            <p><strong>Duração:</strong> 1h 52m</p>
            <p><b>Onde Assistir:</b> TeleCine </p>
            <p><b>Enredo:</b>Obrigada a ir para a faculdade contra a vontade, a rebelde Beca não se interessa em participar de atividades extracurriculares, até surgir a oportunidade de ingressar no grupo musical Barden Bella e competir no Campeonato Regional de Música.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes21">Fechar</button>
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