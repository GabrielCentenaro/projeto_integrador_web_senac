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
        <h1>Oscar</h1>
        <p>Confira, por aqui, os filmes mais aclamados e premiados pela Academia de Artes e Ciências Cinematográficas, que conquistaram a estatueta de Melhor Filme nos últimos anos.</p>
    </div>
  <div class="row g-4 justify-content-center"> 

    <!-- Filme 1 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Oscar ganhadores/oscar1.jpg" class="card-img-top" alt="Amadeus">
        <div class="card-body text-center">
          <h5 class="card-title">Anora</h5>
          <p><strong>Ano:</strong> 2024</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=GuPkfvxmtdw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes1">
            <p><b>Classificação:</b> Provável 16+ com temas adultos</ </p>
            <p><strong>Duração:</strong> 2h 19m</p>
            <p><b>Onde Assistir:</b> Prime Video </p>
            <p><b>Enredo:</b> Anora é um filme de comédia dramática estadunidense de 2024 escrito, dirigido e editado por Sean Baker. É estrelado por Mikey Madison no papel-título de uma dançarina exótica e acompanha o romance conturbado dessa com o filho de um oligarca russo.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
          </div>
        </div>
      </div>
    </div>

   <div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar2.jpg" class="card-img-top" alt="Oppenheimer">
    <div class="card-body text-center">
      <h5 class="card-title">Oppenheimer</h5>
      <p><strong>Ano:</strong> 2023</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=uYPbbksJxIg" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like2" class="like-checkbox">
          <label for="like2" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes2">
        <p><b>Classificação:</b> 16 anos</p>
        <p><strong>Duração:</strong> 3h 0m</p>
        <p><b>Onde Assistir:</b> Prime Video/Netflix </p>
        <p><b>Enredo:</b>O físico J. Robert Oppenheimer trabalha com uma equipe de cientistas durante o Projeto Manhattan, levando ao desenvolvimento da bomba atômica.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
      </div>
    </div>
  </div>
</div>

    <!-- Filme 3 -->
   <div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar3.jpg" class="card-img-top" alt="Tudo em Todo o Lugar ao Mesmo Tempo">
    <div class="card-body text-center">
      <h5 class="card-title">Tudo em Todo o Lugar ao Mesmo Tempo</h5>
      <p><strong>Ano:</strong> 2022</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=kULcXm9V7aY&t=33s" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like3" class="like-checkbox">
          <label for="like3" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes3">
        <p><b>Classificação:</b> 14 anos</p>
        <p><strong>Duração:</strong> 2h 19m</p>
        <p><b>Onde Assistir:</b> Hbo Max </p>
        <p><b>Enredo:</b>Uma ruptura interdimensional bagunça a realidade e uma inesperada heroína precisa usar seus novos poderes para lutar contra os perigos bizarros do multiverso.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
      </div>
    </div>
  </div>
</div>

   <!-- Filme 4: CODA -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar4.jpg" class="card-img-top" alt="CODA">
    <div class="card-body text-center">
      <h5 class="card-title">CODA</h5>
      <p><strong>Ano:</strong> 2021</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=0pmfrE1YL4I" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like4" class="like-checkbox">
          <label for="like4" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes4">
        <p><b>Classificação:</b> 10 anos</p>
        <p><strong>Duração:</strong> 1h 51m</p>
        <p><b>Onde Assistir:</b> Hbo Max </p>
        <p><b>Enredo:</b>Ruby, de 17 anos, é a única pessoa que ouve em uma família de surdos. Quando o negócio de seus pais é ameaçado, ela fica dividida entre seu amor pela música e suas obrigações.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 5: Nomadland -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar5.jpg" class="card-img-top" alt="Nomadland">
    <div class="card-body text-center">
      <h5 class="card-title">Nomadland</h5>
      <p><strong>Ano:</strong> 2020</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=ZV6sRMxt2JU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like5" class="like-checkbox">
          <label for="like5" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes5">
        <p><b>Classificação:</b> 12 anos</p>
        <p><strong>Duração:</strong> 1h 48m</p>
        <p><b>Onde Assistir:</b> Disney+ </p>
        <p><b>Enredo:</b>Uma mulher na casa dos 60 anos que, depois de perder tudo na Grande Recessão, embarca em uma viagem pelo Oeste americano, vivendo como uma nômade moderna.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 20: Parasita -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar6.jpg" class="card-img-top" alt="Parasita">
    <div class="card-body text-center">
      <h5 class="card-title">Parasita</h5>
      <p><strong>Ano:</strong> 2019</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=m4jfE-TxC24" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like20" class="like-checkbox">
          <label for="like20" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes20">
        <p><b>Classificação:</b> 16 anos</p>
        <p><strong>Duração:</strong> 2h 12m</p>
        <p><b>Onde Assistir:</b> Amazon Prime Video / Netflix</p>
        <p><b>Enredo:</b>Toda a família de Ki-taek está desempregada, vivendo em um porão sujo e apertado. Por obra do acaso, ele começa a dar aulas de inglês para uma garota de família rica. Fascinados com a vida luxuosa destas pessoas, pai, mãe e filhos bolam um plano para se infiltrar também na abastada família, um a um. No entanto, os segredos e mentiras necessários à ascensão social cobram o seu preço.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Fechar</button>
      </div>
    </div>
  </div>
</div>


<!-- Filme 6: Green Book: O Guia -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar7.jpg" class="card-img-top" alt="Green Book: O Guia">
    <div class="card-body text-center">
      <h5 class="card-title">Green Book: O Guia</h5>
      <p><strong>Ano:</strong> 2018</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=QxXJ7vkFk48" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like6" class="like-checkbox">
          <label for="like6" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes6">
        <p><b>Classificação:</b> 12 anos</p>
        <p><strong>Duração:</strong> 2h 10m</p>
        <p><b>Onde Assistir:</b> Prime Video </p>
        <p><b>Enredo:</b>Dr. Don Shirley é um pianista afro-americano de renome mundial, prestes a embarcar em uma turnê pelo sul dos Estados Unidos, em 1962. Como precisa de um motorista e guarda-costas, Shirley recruta Tony Lip, um ítalo-americano fanfarrão do Bronx. Apesar de suas diferenças, os dois homens desenvolvem uma ligação inesperada ao enfrentar o racismo e os perigos de uma era de segregação racial.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 7: Moonlight: Sob a Luz do Luar -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar8.jpg" class="card-img-top" alt="Moonlight: Sob a Luz do Luar">
    <div class="card-body text-center">
      <h5 class="card-title">Moonlight: Sob a Luz do Luar</h5>
      <p><strong>Ano:</strong> 2016</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=TmMaUKblWMI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like7" class="like-checkbox">
          <label for="like7" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes7">
        <p><b>Classificação:</b> 16 anos</p>
        <p><strong>Duração:</strong> 1h 51m</p>
        <p><b>Onde Assistir:</b>Prime Video</p>
        <p><b>Enredo:</b>Black trilha uma jornada de autoconhecimento enquanto tenta escapar do caminho fácil da criminalidade e do mundo das drogas de Miami. Encontrando amor em locais surpreendentes, ele sonha com um futuro maravilhoso.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 8: Spotlight – Segredos Revelados -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar9.jpg" class="card-img-top" alt="Spotlight – Segredos Revelados">
    <div class="card-body text-center">
      <h5 class="card-title">Spotlight – Segredos Revelados</h5>
      <p><strong>Ano:</strong> 2015</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=zgicIR5Skwc" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like8" class="like-checkbox">
          <label for="like8" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes8">
        <p><b>Classificação:</b> 12 anos</p>
        <p><strong>Duração:</strong> 2h 8m</p>
        <p><b>Onde Assistir:</b>Prime Video</p>
        <p><b>Enredo:</b>Um grupo de jornalistas investiga o abuso de crianças por padres católicos, acobertados pela Igreja. Eles conseguem reunir documentos que podem provar os crimes cometidos e o envolvimento de líderes religiosos que tentaram ocultar os casos.
          </p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 9: Birdman ou (A Inesperada Virtude da Ignorância) -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar10.jpg" class="card-img-top" alt="Birdman ou (A Inesperada Virtude da Ignorância)">
    <div class="card-body text-center">
      <h5 class="card-title">Birdman ou (A Inesperada Virtude da Ignorância)</h5>
      <p><strong>Ano:</strong> 2014</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=n7kPKVxuz6k" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like9" class="like-checkbox">
          <label for="like9" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes9">
        <p><b>Classificação:</b> 16 anos</p>
        <p><strong>Duração:</strong> 2h 00m</p>
        <p><b>Onde Assistir:</b> Disney + </p>
        <p><b>Enredo:</b>Por mais de 20 anos, o ator Riggan Thomson foi conhecido por interpretar Birdman, um super-herói que se tornou um ícone cultural. Entretanto, ao recusar-se a gravar o quarto filme com o mesmo personagem, sua carreira começa a decair.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 10: 12 Anos de Escravidão -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar11.jpg" class="card-img-top" alt="12 Anos de Escravidão">
    <div class="card-body text-center">
      <h5 class="card-title">12 Anos de Escravidão</h5>
      <p><strong>Ano:</strong> 2013</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=9jSYOrCuJEI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like10" class="like-checkbox">
          <label for="like10" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes10">
        <p><b>Classificação:</b> 14 anos</p>
        <p><strong>Duração:</strong> 2h 14m</p>
        <p><b>Onde Assistir:</b> Paramount + </p>
        <p><b>Enredo:</b>Em 1841, Solomon Northup, negro livre com família, é sequestrado após aceitar um trabalho e vendido como escravo. Por 12 anos enfrenta humilhações físicas e emocionais sob dois senhores, Ford e Epps, lutando para sobreviver à exploração.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 11: Argo -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar12.jpg" class="card-img-top" alt="Argo">
    <div class="card-body text-center">
      <h5 class="card-title">Argo</h5>
      <p><strong>Ano:</strong> 2012</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=6Y_uWmOxvt8" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like11" class="like-checkbox">
          <label for="like11" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes11">
        <p><b>Classificação:</b> 14 anos</p>
        <p><strong>Duração:</strong> 2h 0m</p>
        <p><b>Onde Assistir:</b> Prime Video </p>
        <p><b>Enredo:</b>Durante a crise do Irã em 1980, seis americanos ficaram refugiados na embaixada canadense em Teerã. Para tirá-los de lá, um agente da CIA decide fazer um filme fictício como estratégia para resgatá-los.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 12: O Artista -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar13.jpg" class="card-img-top" alt="O Artista">
    <div class="card-body text-center">
      <h5 class="card-title">O Artista</h5>
      <p><strong>Ano:</strong> 2011</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=gkmMTspxJSk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like12" class="like-checkbox">
          <label for="like12" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes12">
        <p><b>Classificação:</b> 14 anos </p>
        <p><strong>Duração:</strong> 1h 40m</p>
        <p><b>Onde Assistir:</b>Prime Video</p>
        <p><b>Enredo:</b>Na década de 1920, o ator George Valentin é uma estrela do cinema mudo, mas sua carreira está ameaçada pela chegada do cinema sonoro. Enquanto ele luta para manter seus filmes, Peppy Miller, uma coadjuvante, alcança a fama.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 13: O Discurso do Rei -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar14.jpg" class="card-img-top" alt="O Discurso do Rei">
    <div class="card-body text-center">
      <h5 class="card-title">O Discurso do Rei</h5>
      <p><strong>Ano:</strong> 2010</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=MBw-pEMr4Wo" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like13" class="like-checkbox">
          <label for="like13" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes13">
        <p><b>Classificação:</b> 16 anos</p>
        <p><strong>Duração:</strong> 1h 58m</p>
        <p><b>Onde Assistir:</b>Amazon Prime Video</p>
        <p><b>Enredo:</b>O Príncipe Albert da Inglaterra deve ascender ao trono como Rei George VI, mas ele tem um problema de fala. Sabendo que o país precisa que seu marido seja capaz de se comunicar perfeitamente, Elizabeth contrata Lionel Logue, um ator australiano e fonoaudiólogo, para ajudar o Príncipe a superar a gagueira. Uma extraordinária amizade desenvolve-se entre os dois homens, e Logue usa meios não convencionais para ensinar o monarca a falar com segurança.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Fechar</button>
      </div>
    </div>
  </div>
</div>


<!-- Filme 14: Guerra ao Terror -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar15.jpg" class="card-img-top" alt="Guerra ao Terror">
    <div class="card-body text-center">
      <h5 class="card-title">Guerra ao Terror</h5>
      <p><strong>Ano:</strong> 2008</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=QIiI0W9nUBE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like14" class="like-checkbox">
          <label for="like14" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes14">
        <p><b>Classificação:</b> 14 anos</p>
        <p><strong>Duração:</strong> 2h 11m</p>
        <p><b>Onde Assistir:</b> Amazon Prime Video</p>
        <p><b>Enredo:</b>JT Sanborn, Brian Geraghty e Matt Thompson integram o esquadrão antibombas do exército americano em missão no Iraque. Eles trabalham na destruição de um explosivo, para que seja detonado sem atingir alguém. Entretanto, um erro faz com que o artefato exploda e mate Thompson. Em seu lugar é enviado o sargento William James, que possui muito sangue-frio, o que incomoda Sanborn. Apesar disto, o trio segue na ativa, tendo consciência de que cada dia concluído de trabalho é um dia a mais de vida.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 15: Quem Quer Ser um Milionário? -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar16.jpg" class="card-img-top" alt="Quem Quer Ser um Milionário?">
    <div class="card-body text-center">
      <h5 class="card-title">Quem Quer Ser um Milionário?</h5>
      <p><strong>Ano:</strong> 2008</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=SQ7P5wEI2CA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like15" class="like-checkbox">
          <label for="like15" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes15">
        <p><b>Classificação:</b> 16 anos</p>
        <p><strong>Duração:</strong> 2h 0m</p>
        <p><b>Onde Assistir:</b>Prime Video</p>
        <p><b>Enredo:</b>Jamal é um jovem que trabalha servindo chá em uma empresa de telemarketing. Sua infância foi difícil, tendo que fugir da miséria e violência para conseguir chegar ao emprego atual. Um dia ele se inscreve no popular programa de TV "Quem Quer Ser um Milionário? e encontra em fatos de sua vida as respostas das perguntas feitas.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 16: Onde os Fracos Não Têm Vez -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar17.jpg" class="card-img-top" alt="Onde os Fracos Não Têm Vez">
    <div class="card-body text-center">
      <h5 class="card-title">Onde os Fracos Não Têm Vez</h5>
      <p><strong>Ano:</strong> 2007</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=Cc0mZzu6R_4" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like16" class="like-checkbox">
          <label for="like16" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes16">
        <p><b>Classificação:</b> 16 anos</p>
        <p><strong>Duração:</strong> 2h 2m</p>
        <p><b>Onde Assistir:</b>Mercado Play</p>
        <p><b>Enredo:</b>Enquanto caçava, Llewelyn Moss encontrou vestígios de uma venda de drogas. Apesar de saber que não deve, ele não resiste e leva o dinheiro encontrado com ele. O caçador se transforma em caça quando o impiedoso assassino Chigurh encontra seus rastros. Como se não bastasse um matador atrás de Moss, o xerife também passa a procurá-lo.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 17: Os Infiltrados -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar18.jpg" class="card-img-top" alt="Os Infiltrados">
    <div class="card-body text-center">
      <h5 class="card-title">Os Infiltrados</h5>
      <p><strong>Ano:</strong> 2006</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=PYJQEb8bPew" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like17" class="like-checkbox">
          <label for="like17" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes17">
        <p><b>Classificação:</b> 18 anos</p>
        <p><strong>Duração:</strong> 2h 31m</p>
        <p><b>Onde Assistir:</b>Prime Video</p>
        <p><b>Enredo:</b>Billy Costigan, um jovem policial, recebe a missão de se infiltrar na máfia, no grupo comandado por Frank Costello. Billy conquista sua confiança ao mesmo tempo em que Colin Sullivan, um criminoso que atuou na polícia como informante de Costello, também ascende dentro da corporação. Tanto Billy quanto Colin se sentem aflitos devido à vida dupla que levam. Mas, quando a máfia e a polícia descobrem que há um espião entre eles, a vida de ambos passa a correr perigo.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 18: Crash – No Limite -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar19.jpg" class="card-img-top" alt="Crash – No Limite">
    <div class="card-body text-center">
      <h5 class="card-title">Crash – No Limite</h5>
      <p><strong>Ano:</strong> 2005</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=wRoGIOjwgBs" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like18" class="like-checkbox">
          <label for="like18" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes18">
        <p><b>Classificação:</b> 14 anos</p>
        <p><strong>Duração:</strong> 1h 52m</p>
        <p><b>Onde Assistir:</b>Prime Video</p>
        <p><b>Enredo:</b>Em LA, vidas de pessoas de diferentes etnias se entrelaçam após um incidente. Preconceitos e estereótipos influenciam suas decisões e comportamentos, revelando como tensões raciais moldam relacionamentos e expõem a fragilidade da coexistência urbana.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 19: Menina de Ouro -->
<div class="col-md-3">
  <div class="card">
    <img src="Oscar ganhadores/oscar20.jpg" class="card-img-top" alt="Menina de Ouro">
    <div class="card-body text-center">
      <h5 class="card-title">Menina de Ouro</h5>
      <p><strong>Ano:</strong> 2004</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=M-sfwKVcrsQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like19" class="like-checkbox">
          <label for="like19" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes19">
        <p><b>Classificação:</b> 12 anos</p>
        <p><strong>Duração:</strong> 2h 12m</p>
        <p><b>Onde Assistir:</b>Prime Video</p>
        <p><b>Enredo:</b>Frankie Dunn é um veterano treinador de boxe de Los Angeles que mantém quase todos a uma certa distância, exceto o velho amigo e sócio Eddie Dupris. Quando Maggie Fitzgerald, uma operária transferida de Missouri, chega ao ginásio de Frankie em busca de sua experiência, ele fica relutante em treinar a jovem. Mas quando cede ao seu jeito reservado, os dois formam um vínculo muito próximo que inevitavelmente mudará suas vidas.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Fechar</button>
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