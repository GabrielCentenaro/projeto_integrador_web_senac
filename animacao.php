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
        <h1>Filmes de Animação</h1>
        <p>A magia do traço e da imaginação! Aventuras que encantam todas as idades, com histórias emocionantes, personagens inesquecíveis e visuais de tirar o fôlego.</p>
    </div>

  <div class="row g-4" id="accordionAnimacao">

    <!-- 1 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Animação pôster/animacao1.jpg" class="card-img-top" alt="Kubo e as Cordas Mágicas">
        <div class="card-body text-center">
          <h5 class="card-title">Kubo e as Cordas Mágicas</h5>
          <p><strong>Ano:</strong> 2016</p>
           <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=HngNDBWfrMg" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a> 
          <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes1">
            <p><strong>Classificação:</strong> 10 anos </p>
            <p><strong>Duração:</strong> 1h 41m</p>
            <p><strong>Onde Assistir:</strong> Prime video</p>
            <p><strong>Enredo:</strong> Kubo invoca acidentalmente um espírito maligno que busca vingança e é obrigado a desvendar o mistério de seu falecido pai samurai e seu arsenal místico. Além disso, ele deve descobrir seus próprios poderes mágicos.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- 2 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Animação pôster/animacao2.jpg" class="card-img-top" alt="Ana e Bruno">
        <div class="card-body text-center">
          <h5 class="card-title">Ana e Bruno</h5>
          <p><strong>Ano:</strong> 2017</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=4MFURbSQbpw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like2" class="like-checkbox">
          <label for="like2" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes2">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 1h 36m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Depois de um acidente terrível, a pequena Ana precisa salvar a mãe. A saída é reunir os amigos imaginários e procurar seu pai.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- 3 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Animação pôster/animacao3.jpg" class="card-img-top" alt="Predador Assassino de Assassino">
        <div class="card-body text-center">
          <h5 class="card-title">Predador Assassino de Assassino</h5>
          <p><strong>Ano:</strong> 2025</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=8pjBn8IX5-c" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like3" class="like-checkbox">
          <label for="like3" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes3">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 1h 30m</p>
            <p><strong>Onde Assistir:</strong> Disney +</p>
            <p><strong>Enredo:</strong> Uma viking, um ninja e um piloto da Segunda Guerra encontram um caçador intergaláctico.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- 4 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Animação pôster/animacao4.jpg" class="card-img-top" alt="Flow">
        <div class="card-body text-center">
          <h5 class="card-title">Flow</h5>
          <p><strong>Ano:</strong> 2024</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=6QTSPE80Mj8" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like4" class="like-checkbox">
          <label for="like4" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes4">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 25m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Gato é um animal solitário, mas quando seu lar é devastado por uma grande inundação, ele encontra refúgio em um barco povoado por várias espécies, e tem que se unir a elas apesar de suas diferenças.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- 5 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Animação pôster/animacao5.jpg" class="card-img-top" alt="The Lord of the Rings: The War of the Rohirrim">
        <div class="card-body text-center">
          <h5 class="card-title">The Lord of the Rings: The War of the Rohirrim</h5>
          <p><strong>Ano:</strong> 2024</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=gCUg6Td5fgQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like5" class="like-checkbox">
          <label for="like5" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes5">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 2h 14m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Um ataque repentino de Wulf, um implacável senhor Dunlending, força Helm Mão-de-Martelo e seu povo a fazer uma última resistência na antiga fortaleza de Hornburg. Em uma situação desesperadora, a filha de Helm lidera a resistência.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- 6 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Animação pôster/animacao6.jpg" class="card-img-top" alt="A Fuga das Galinhas: A Ameaça dos Nuggets">
        <div class="card-body text-center">
          <h5 class="card-title">A Fuga das Galinhas: A Ameaça dos Nuggets</h5>
          <p><strong>Ano:</strong> 2023</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=oxYQb-WxPPk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like6" class="like-checkbox">
          <label for="like6" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes6">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 41m</p>
            <p><strong>Onde Assistir:</strong> Netflix</p>
            <p><strong>Enredo:</strong> AUm grupo de galinhas destemidas se une para enfrentar uma nova ameaça: uma fazenda muito suspeita, com cheiro de fritura no ar.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- 7 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Animação pôster/animacao7.jpg" class="card-img-top" alt="Nimona">
        <div class="card-body text-center">
          <h5 class="card-title">Nimona</h5>
          <p><strong>Ano:</strong> 2023</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=yBiU39bUFlA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like7" class="like-checkbox">
          <label for="like7" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes7">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 1h 41m</p>
            <p><strong>Onde Assistir:</strong> Netflix</p>
            <p><strong>Enredo:</strong> Um cavaleiro é acusado de um crime que não cometeu, e a única pessoa que pode ajudá-lo a provar sua inocência é Nimona, uma adolescente que muda de forma e que também pode ser um monstro que ele jurou matar.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- 8 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Animação pôster/animacao8.jpg" class="card-img-top" alt="Mavkra: Aventura na Floresta">
        <div class="card-body text-center">
          <h5 class="card-title">Mavkra: Aventura na Floresta</h5>
          <p><strong>Ano:</strong> 2023</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=MYWeZlcJu-A" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like8" class="like-checkbox">
          <label for="like8" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes8">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 39m</p>
            <p><strong>Onde Assistir:</strong> Telecine</p>
            <p><strong>Enredo:</strong> Mavka é uma Alma da Floresta e foi escolhida como a nova guardiã do reino, sendo sua principal missão proteger a floresta. Mas quando Mavka se apaixona pelo jovem Lucas, a avarenta Kylina decide assumir o controle da floresta.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- 9 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Animação pôster/animacao9.jpg" class="card-img-top" alt="Ne Zha 1">
        <div class="card-body text-center">
          <h5 class="card-title">Ne Zha </h5>
          <p><strong>Ano:</strong> 2019</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=4ut1mECbpFc" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like9" class="like-checkbox">
          <label for="like9" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes9">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 50m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Ne Zha é um filme chinês de animação 3D de 2019 que se tornou um marco cultural e um fenômeno de bilheteria. A produção redefiniu o potencial comercial e artístico da animação chinesa, tornando-se o filme de animação em língua não inglesa mais lucrativo da história e a maior bilheteria de animação na China.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- 10 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Animação pôster/animacao10.jpg" class="card-img-top" alt="O Serviço de Entrega da Kiki">
        <div class="card-body text-center">
          <h5 class="card-title">O Serviço de Entrega da Kiki</h5>
          <p><strong>Ano:</strong> 1989</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=4bG17OYs-GA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like10" class="like-checkbox">
          <label for="like10" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes10">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 52m</p>
            <p><strong>Onde Assistir:</strong> Netflix</p>
            <p><strong>Enredo:</strong> Por ordem de sua mãe, Kiki parte para um aprendizado de um ano, acompanhada por seu gato preto. A um comando de sua vassoura mágica, ela vai parar na charmosa cidadezinha de Moreoastal. Infelizmente, os hotéis locais não aceitam bruxas e a polícia a flagra fazendo algumas travessuras.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- 11 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Animação pôster/animacao11.jpg" class="card-img-top" alt="Coraline e o Mundo Secreto">
        <div class="card-body text-center">
          <h5 class="card-title">Coraline e o Mundo Secreto</h5>
          <p><strong>Ano:</strong> 2009</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=X3Pc9emMSxk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like11" class="like-checkbox">
          <label for="like11" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes11">
            <p><strong>Classificação:</strong> 10 anos</p>
            <p><strong>Duração:</strong> 1h 40m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Coraline descobre uma porta para um mundo alternativo onde tudo parece perfeito, pais afetuosos e desejos realizados. Porém todos têm botões nos olhos, e logo percebe que essa realidade paralela esconde intenções sombrias para mantê-la presa.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- 12 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Animação pôster/animacao12.jpg" class="card-img-top" alt="Memórias de um Caracol">
        <div class="card-body text-center">
          <h5 class="card-title">Memórias de um Caracol</h5>
          <p><strong>Ano:</strong> 2024</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=pXRQHv4ccBU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like12" class="like-checkbox">
          <label for="like12" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes12">
            <p><strong>Classificação:</strong> 14 anos </p>
            <p><strong>Duração:</strong> 1h 35m</p>
            <p><strong>Onde Assistir:</strong> Apple tv</p>
            <p><strong>Enredo:</strong> Após uma série de infortúnios, uma desajustada e melancólica colecionadora de caracóis aprende a encontrar confiança em si mesma em meio à desordem da vida cotidiana.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Fechar</button>
          </div>
        </div>
      </div>
    </div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Animação pôster/animacao17.jpg" class="card-img-top" alt="Wolfwalkers">
    <div class="card-body text-center">
      <h5 class="card-title">Wolfwalkers</h5>
      <p><strong>Ano:</strong> 2020</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=d_Z_tybgPgg" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like17" class="like-checkbox">
          <label for="like17" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes17">
        <p><strong>Classificação:</strong> 10 anos</p>
        <p><strong>Duração:</strong> 1h 43m</p>
        <p><strong>Onde Assistir:</strong> Apple TV</p>
        <p><strong>Enredo:</strong> Em uma época de superstição e magia, Robyn, uma jovem aprendiz de caçadora, chega à Irlanda com seu pai para erradicar a última matilha. No entanto, ela se torna amiga de um deles.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Animação pôster/animacao14.jpg" class="card-img-top" alt="Transformers One">
    <div class="card-body text-center">
      <h5 class="card-title">Transformers: O Início</h5>
      <p><strong>Ano:</strong> 2024</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=ZMwravIqS1U" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like14" class="like-checkbox">
          <label for="like14" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes14">
        <p><strong>Classificação:</strong> 10 anos</p>
        <p><strong>Duração:</strong> 1h 44m</p>
        <p><strong>Onde Assistir:</strong> Netflix</p>
        <p><strong>Enredo:</strong> A origem de Optimus Prime e Megatron, irmãos de armas, lutando juntos pelo futuro de Cybertron.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Animação pôster/animacao15.jpg" class="card-img-top" alt="Batman: Samurai vs Yakuza">
    <div class="card-body text-center">
      <h5 class="card-title">Batman Ninja vs. Yakuza League</h5>
      <p><strong>Ano:</strong> 2025</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=QleeDtH_WWE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like15" class="like-checkbox">
          <label for="like15" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes15">
        <p><strong>Classificação:</strong> 14 anos</p>
        <p><strong>Duração:</strong> 1h 29m</p>
        <p><strong>Onde Assistir:</strong> HBO Max</p>
        <p><strong>Enredo:</strong> Batman e seus aliados precisam salvar Gotham quando uma ilha gigante chamada Hinomoto flutua nos céus da cidade e os Yakuza dominam a região.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Animação pôster/animacao16.jpg" class="card-img-top" alt="Liga dos Super Pets">
    <div class="card-body text-center">
      <h5 class="card-title">DC Liga dos Superpets</h5>
      <p><strong>Ano:</strong> 2022</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=1dd0ecrO89o" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like16" class="like-checkbox">
          <label for="like16" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes16">
        <p><strong>Classificação:</strong> Livre</p>
        <p><strong>Duração:</strong> 1h 45m</p>
        <p><strong>Onde Assistir:</strong> HBO Max</p>
        <p><strong>Enredo:</strong> Krypto e outros animais usam seus poderes recém-descobertos para resgatar a Liga da Justiça sequestrada.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Animação pôster/animacao18.jpg" class="card-img-top" alt="Batman: Samurai vs Yakuza">
    <div class="card-body text-center">
      <h5 class="card-title">A Viagem de Chihiro</h5>
      <p><strong>Ano:</strong> 2001</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=SgZI655GgHk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like18" class="like-checkbox">
          <label for="like18" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes18">
        <p><strong>Classificação:</strong> Livre </p>
        <p><strong>Duração:</strong> 2h 05m</p>
        <p><strong>Onde Assistir:</strong> Netflix </p>
        <p><strong>Enredo:</strong>Chihiro e seus pais estão se mudando para uma cidade diferente. A caminho da nova casa, o pai decide pegar um atalho. Eles se deparam com uma mesa repleta de comida, embora ninguém esteja por perto. Chihiro sente o perigo, mas seus pais começam a comer. Quando anoitece, eles se transformam em porcos. Agora, apenas Chihiro pode salvá-los.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Animação pôster/animacao19.jpg" class="card-img-top" alt="Batman: Samurai vs Yakuza">
    <div class="card-body text-center">
      <h5 class="card-title">Divertida Mente 2</h5>
      <p><strong>Ano:</strong> 2024</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=yAZxx8t9zig" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like19" class="like-checkbox">
          <label for="like19" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes19">
        <p><strong>Classificação:</strong> Livre </p>
        <p><strong>Duração:</strong> 1h 36m</p>
        <p><strong>Onde Assistir:</strong> Diseny + </p>
        <p><strong>Enredo:</strong>Com um salto temporal, Riley se encontra mais velha, passando pela tão temida adolescência. Junto com o amadurecimento, a sala de controle também está passando por uma adaptação para dar lugar a algo totalmente inesperado: novas emoções. As já conhecidas, Alegria, Raiva, Medo, Nojinho e Tristeza não têm certeza de como se sentir quando novos inquilinos chegam ao local.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Animação pôster/animacao20.jpg" class="card-img-top" alt="Batman: Samurai vs Yakuza">
    <div class="card-body text-center">
      <h5 class="card-title">Meu Amigo Totoro</h5>
      <p><strong>Ano:</strong> 1988 </p>
       <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=92a7Hj0ijLs" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like20" class="like-checkbox">
          <label for="like20" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes20">
        <p><strong>Classificação:</strong> Livre </p>
        <p><strong>Duração:</strong> 1h 26m</p>
        <p><strong>Onde Assistir:</strong> Nteflix </p>
        <p><strong>Enredo:</strong>As irmãs Satsuki e Mei se mudam para o campo para ficar mais perto do hospital onde sua mãe está internada. Lá conhecem os Totoros, adoráveis criaturas místicas e alegres, que só podem ser vistas pelas crianças. Com eles, as duas irmãs viverão mágicas aventuras no campo.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Animação pôster/animacao21.jpg" class="card-img-top" alt="Batman: Samurai vs Yakuza">
    <div class="card-body text-center">
      <h5 class="card-title">Red: Crescer é uma Fera</h5>
      <p><strong>Ano:</strong> 2022</p>
       <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes21">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=5DrcREFWblA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like21" class="like-checkbox">
          <label for="like21" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes21">
        <p><strong>Classificação:</strong> Livre </p>
        <p><strong>Duração:</strong> 1h 40m</p>
        <p><strong>Onde Assistir:</strong> Disney + </p>
        <p><strong>Enredo:</strong>Uma menina de 13 anos começa a se transformar em um panda vermelho gigante sempre que fica animada.</p>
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