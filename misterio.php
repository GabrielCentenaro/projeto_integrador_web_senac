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
        <h1>Filmes de Mistério</h1>
        <p>Prepare-se para desvendar enigmas! Esta coleção, traz filmes repletos de suspense, mistérios, reviravoltas chocantes e detetives, astutos, em busca da verdade oculta.</p>
    </div>
  <div class="row g-4" id="accordionMisterio">

    <!-- Filme 1 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio1.jpg" class="card-img-top" alt="Entre Facas e Segredos">
        <div class="card-body text-center">
          <h5 class="card-title">Entre Facas e Segredos</h5>
          <p><strong>Ano:</strong> 2019</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=w8GBFvqP1cM" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes1">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 2h 10m</p>
            <p><b>Onde assistir:</b> Netflix</p>
            <p><b>Enredo:</b> Depois de fazer 85 anos, Harlan Thrombey, um famoso escritor de histórias policiais, é encontrado morto. Contratado para investigar o caso, o detetive Benoit Blanc descobre que, entre os funcionários misteriosos e a família conflituosa de Harlan, todos podem ser considerados suspeitos do crime.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 2 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio2.jpg" class="card-img-top" alt="Glass Onion: Entre Facas e Segredos">
        <div class="card-body text-center">
          <h5 class="card-title">Glass Onion: Entre Facas e Segredos</h5>
          <p><strong>Ano:</strong> 2022</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=gj5ibYSz8C0" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like2" class="like-checkbox">
          <label for="like2" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes2">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 2h 19m</p>
            <p><b>Onde assistir:</b> Netflix</p>
            <p><b>Enredo:</b> O ricaço Miles Bron convida seus amigos excêntricos para sua ilha para jogar um jogo de detetive. Mas um assassinato real é cometido e as coisas saem do controle. Todos são suspeitos e a morte pode vir de onde se menos imagina.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 3 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio3.jpg" class="card-img-top" alt="O Assassinato no Expresso Oriente">
        <div class="card-body text-center">
          <h5 class="card-title">O Assassinato no Expresso Oriente</h5>
          <p><strong>Ano:</strong> 2017</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=1LqXLJEq4sw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like3" class="like-checkbox">
          <label for="like3" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes3">
            <p><b>Classificação:</b> 12 anos</p>
            <p><strong>Duração:</strong> 1h 54m</p>
            <p><b>Onde assistir:</b> Disney +</p>
            <p><b>Enredo:</b>Ocorre um assassinato em um luxuoso trem. O famoso detetive Hercule Poirot, que também estava a bordo, precisa correr contra o tempo para resolver o caso.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 4 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio4.jpg" class="card-img-top" alt="A Noite das Bruxas">
        <div class="card-body text-center">
          <h5 class="card-title">A Noite das Bruxas</h5>
          <p><strong>Ano:</strong> 2023</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=RLePXMcmuQY" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like4" class="like-checkbox">
          <label for="like4" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes4">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 43m</p>
            <p><b>Onde assistir:</b> Disney +</p>
            <p><b>Enredo:</b> O detetive belga Hercule Poirot investiga um assassinato enquanto participa de uma sessão espírita de Halloween em um palazzo assombrado em Veneza, Itália.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 5 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio5.jpg" class="card-img-top" alt="Morte no Nilo">
        <div class="card-body text-center">
          <h5 class="card-title">Morte no Nilo</h5>
          <p><strong>Ano:</strong> 2022</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=TnsWeoZfxlM" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like5" class="like-checkbox">
          <label for="like5" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes5">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 2h 07m</p>
            <p><b>Onde assistir:</b> Disney +</p>
            <p><b>Enredo:</b> As férias do detetive belga Hercule Poirot à bordo de um glamouroso cruzeiro no Egito se transforma em uma caçada a um assassino quando a lua de mel de um famoso casal é interrompida.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 6 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio6.jpg" class="card-img-top" alt="A Casa Torta">
        <div class="card-body text-center">
          <h5 class="card-title">A Casa Torta</h5>
          <p><strong>Ano:</strong> 2017</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=ERj3KafjfRk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like6" class="like-checkbox">
          <label for="like6" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes6">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 55m</p>
            <p><b>Onde assistir:</b> prime video</p>
            <p><b>Enredo:</b> As circunstâncias suspeitas em torno da morte de um patriarca idoso são investigadas pelo detetive particular Charles Hayward, que deve encontrar o assassino antes de Scotland Yard intervir e expor segredos obscuros de família.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
          </div>
        </div>
      </div>
    </div>


    <!-- Filme 8 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio8.jpg" class="card-img-top" alt="A Mulher Sem Cabeça">
        <div class="card-body text-center">
          <h5 class="card-title">A Mulher Sem Cabeça</h5>
          <p><strong>Ano:</strong> 2008</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=J31Fha1qElA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like8" class="like-checkbox">
          <label for="like8" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes8">
            <p><b>Classificação:</b> 18 anos</p>
            <p><strong>Duração:</strong> 1h 27m</p>
            <p><b>Onde assistir:</b> mubi</p>
            <p><b>Enredo:</b> Em um momento de distração, uma mulher com seu carro bate contra algo. Depois de alguns dias, ela conta ao marido que atropelou alguém na estrada. Juntos, eles viajam pelo caminho onde encontram um animal morto. Na região não há notícias de qualquer acidente.Tudo volta ao normal e os maus momentos parecem ter sido superados. Entretanto, a notícia de uma descoberta macabra preocupa novamente a todos.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 9 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio9.jpg" class="card-img-top" alt="Mistério no Mediterrâneo">
        <div class="card-body text-center">
          <h5 class="card-title">Mistério no Mediterrâneo</h5>
          <p><strong>Ano:</strong> 2019</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=ZewCCWbPlsY" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like9" class="like-checkbox">
          <label for="like9" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes9">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 37m</p>
            <p><b>Onde assistir:</b> netflix</p>
            <p><b>Enredo:</b> Em uma incrível viagem à Europa, um policial de Nova York e sua esposa cabeleireira tentam solucionar um caso de assassinato a bordo do iate de um bilionário.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 10 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio10.jpg" class="card-img-top" alt="Mistério em Paris">
        <div class="card-body text-center">
          <h5 class="card-title">Mistério em Paris</h5>
          <p><strong>Ano:</strong> 2023</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=FDcsfr7bsE8" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like10" class="like-checkbox">
          <label for="like10" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes10">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 30m</p>
            <p><b>Onde assistir:</b> Netflix</p>
            <p><b>Enredo:</b> Nick e Audrey Spitz abrem uma agência de investigação e finalmente conseguem um caso importante: um amigo bilionário é sequestrado no dia de seu próprio casamento.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
          </div>
        </div>
      </div>
    </div>


    <!-- Filme 11 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio11.jpg" class="card-img-top" alt="Enola Holmes">
        <div class="card-body text-center">
          <h5 class="card-title">Enola Holmes</h5>
          <p><strong>Ano:</strong> 2020</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=1d0Zf9sXlHk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like11" class="like-checkbox">
          <label for="like11" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes11">
            <p><b>Classificação:</b> 12 anos</p>
            <p><strong>Duração:</strong> 2h 03m</p>
            <p><b>Onde assistir:</b> Netflix</p>
            <p><b>Enredo:</b>Enola Holmes usa seus poderes de dedução para despistar seu irmão Sherlock e encontrar sua mãe.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 7 -->
    <div class="col-md-3">
       <div class="card">
       <img src="Mistério posters/misterio7.jpg" class="card-img-top" alt="Enola Holmes 2">
       <div class="card-body text-center">
      <h5 class="card-title">Enola Holmes 2</h5>
      <p><strong>Ano:</strong> 2022</p>
     <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=KKXNmYoPkx0" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like7" class="like-checkbox">
          <label for="like7" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes7">
        <p><b>Classificação:</b> 12 anos</p>
        <p><strong>Duração:</strong> 2h 10m</p>
        <p><b>Onde assistir:</b> Netflix</p>
        <p><b>Enredo:</b>Em seu primeiro caso oficial como detetive, Enola precisa encontrar uma menina desaparecida. Para isso, ela conta com a ajuda dos amigos e do irmão, Sherlock.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
      </div>
        </div>
      </div>
      </div>

    <!-- Filme 12 -->
    <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio12.jpg" class="card-img-top" alt="A Gangue Zip Zap">
        <div class="card-body text-center">
          <h5 class="card-title">A Gangue Zip Zap</h5>
          <p><strong>Ano:</strong> 2013</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=FSTLCpq9rRE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like12" class="like-checkbox">
          <label for="like12" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes12">
            <p><b>Classificação:</b> Livre</p>
            <p><strong>Duração:</strong> 1h 32m</p>
            <p><b>Onde assistir:</b> prime video</p>
            <p><b>Enredo:</b> Os irmãos gêmeos Zip e Zap são castigados na escola e, então, enviados para um centro de educação muito rígido. O diretor dessa escola é Falconetti, um homem muito bravo e que repudia qualquer forma de lazer e entretenimento. Cansados dessa situação, Zip e Zap formam um grupo que tem como princípios a coragem, a amizade e inteligência, para poder fazer suas travessuras e desafiar o diretor. Eles acabam descobrindo um segredo escondido dentro da escola, que os leva a uma maravilhosa aventura.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Fechar</button>
          </div>
        </div>
      </div>
    </div>

     <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio13.jpg" class="card-img-top" alt="Oito Mulheres e um Segredo">
        <div class="card-body text-center">
          <h5 class="card-title">Oito Mulheres e um Segredo</h5>
          <p><strong>Ano:</strong> 219</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=eRVknc7kQGQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like13" class="like-checkbox">
          <label for="like13" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes13">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 51m</p>
            <p><b>Onde assistir:</b> Hbo Max</p>
            <p><b>Enredo:</b> Recém-saída da prisão, Debbie Ocean logo procura sua ex-parceira Lou para realizar um elaborado assalto: roubar um colar de diamantes no valor de 150 milhões de dólares, que a empresa Cartier mantém em um cofre. O plano é convencer a organização a emprestá-lo para que a estrela Daphne Kluger use a joia no badalado Met Gala, um dos eventos mais chiques e vistosos de Nova York. Para tanto, Debbie e Lou reúnem uma equipe composta apenas por mulheres: Nine Ball, Amita, Constance, Rose e Tammy.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Fechar</button>
          </div>
        </div>
      </div>
    </div> 

     <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio14.jpg" class="card-img-top" alt="Garota Exemplar">
        <div class="card-body text-center">
          <h5 class="card-title">Garota Exemplar</h5>
          <p><strong>Ano:</strong> 2014</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=tKwEdRC26xA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like14" class="like-checkbox">
          <label for="like14" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes14">
            <p><b>Classificação:</b> 16 anos</p>
            <p><strong>Duração:</strong> 2h 29m</p>
            <p><b>Onde assistir:</b> prime video</p>
            <p><b>Enredo:</b> No dia de seu quinto aniversário de casamento, Amy desaparece. Quando as aparências de uma união feliz começam a desmoronar, Nick, seu marido, torna-se o principal suspeito. Com a ajuda de sua irmã gêmea, ele tenta provar sua inocência, ao mesmo tempo em que investiga o que realmente aconteceu com a mulher.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
          </div>
        </div>
      </div>
    </div>

     <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio15.jpg" class="card-img-top" alt="A Lenda do Tesouro Perdido">
        <div class="card-body text-center">
          <h5 class="card-title">A Lenda do Tesouro Perdido</h5>
          <p><strong>Ano:</strong> 2013</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=OZZ_ESN1Hpc" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like15" class="like-checkbox">
          <label for="like15" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes15">
            <p><b>Classificação:</b> Livre</p>
            <p><strong>Duração:</strong> 2h 25m</p>
            <p><b>Onde assistir:</b> Disney +</p>
            <p><b>Enredo:</b> O historiador e decodificador Ben Gates tem procurado, durante toda a sua vida, um conhecido tesouro que existe desde a criação dos Estados Unidos. Ao participar de uma expedição liderada pelo caçador de tesouros Ian Howe, Gates encontra um navio colonial preso no gelo do Círculo Ártico que tem uma pista ligando o tesouro com a Declaração da Independência. Mas quando Howe o trai, Gates tem que correr para conseguir o documento antes do seu falso colega.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Fechar</button>
          </div>
        </div>
      </div>
    </div>

     <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio16.jpg" class="card-img-top" alt="A Lenda do Tesouro Perdido: Livro dos Segredos">
        <div class="card-body text-center">
          <h5 class="card-title">A Lenda do Tesouro Perdido: Livro dos Segredos</h5>
          <p><strong>Ano:</strong> 2007</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=UI0EQsDrLOA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like16" class="like-checkbox">
          <label for="like16" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes16">
            <p><b>Classificação:</b> 10 anos</p>
            <p><strong>Duração:</strong> 2h 04m</p>
            <p><b>Onde assistir:</b> Disney +</p>
            <p><b>Enredo:</b> Quando uma página perdida do diário de John Wilkes Booth reaparece, o bisavô de Ben Gates torna-se o principal conspirador do assassinato de Abraham Lincoln. Querendo provar a inocência do parente, Ben reúne mais uma vez sua equipe e segue uma série de pistas, que os levam de Paris a Londres antes de retornarem aos Estados Unidos.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
          </div>
        </div>
      </div>
    </div>

     <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio17.jpg" class="card-img-top" alt="A Lenda do Tesouro Perdido: Livro dos Segredos">
        <div class="card-body text-center">
          <h5 class="card-title">twin peaks os últimos dias de laura palmer</h5>
          <p><strong>Ano:</strong> 1992</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=nLly1a6tapU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like17" class="like-checkbox">
          <label for="like17" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes17">
            <p><b>Classificação:</b> 18 anos</p>
            <p><strong>Duração:</strong> 2h 15m</p>
            <p><b>Onde assistir:</b> Prime Video </p>
            <p><b>Enredo:</b>Na cidade de Twin Peaks, a jovem Laura Palmer vive seus últimos dias entre indecisões amorosas que a levam a alternar como amantes dois colegas de escola, o problemático Bobby e o introspectivo James.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Fechar</button>
          </div>
        </div>
      </div>
    </div>

     <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio18.jpg" class="card-img-top" alt="A Lenda do Tesouro Perdido: Livro dos Segredos">
        <div class="card-body text-center">
          <h5 class="card-title">O Clube do Crime das Quintas-Feiras</h5>
          <p><strong>Ano:</strong> 2025</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=zYpJdKsQOUE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like18" class="like-checkbox">
          <label for="like18" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes18">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 58m</p>
            <p><b>Onde assistir:</b> Netflix </p>
            <p><b>Enredo:</b>Quatro aposentados resolvem antigos casos de homicídio por diversão. Mas seu hobby toma um rumo inesperado quando eles se deparam com um verdadeiro assassinato para desvendar.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Fechar</button>
          </div>
        </div>
      </div>
    </div>

     <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio19.jpg" class="card-img-top" alt="A Lenda do Tesouro Perdido: Livro dos Segredos">
        <div class="card-body text-center">
          <h5 class="card-title">Morte Morte Morte</h5>
          <p><strong>Ano:</strong> 2022</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=x_MqwWuK4Z8" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like19" class="like-checkbox">
          <label for="like19" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes19">
            <p><b>Classificação:</b> 16 anos</p>
            <p><strong>Duração:</strong> 1h 35m</p>
            <p><b>Onde assistir:</b> Netflix </p>
            <p><b>Enredo:</b>Um grupo de jovens planeja uma festa durante um furacão em uma mansão numa ilha remota. A celebração se torna mortal quando um assassino começa a eliminá-los, um por um.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes119">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <img src="Mistério posters/misterio20.jpg" class="card-img-top" alt="A Lenda do Tesouro Perdido: Livro dos Segredos">
        <div class="card-body text-center">
          <h5 class="card-title">Sombras de um Crime</h5>
          <p><strong>Ano:</strong> 2022</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=oA1r4-LFXcg" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like20" class="like-checkbox">
          <label for="like20" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes20">
            <p><b>Classificação:</b> 16 anos</p>
            <p><strong>Duração:</strong> 1h 49m</p>
            <p><b>Onde assistir:</b> Hbo Max </p>
            <p><b>Enredo:</b>O detetive Phillip Marlowe se envolve em uma investigação com uma família rica em Bay City, Califórnia, depois que uma mulher misteriosa o contrata para encontrar seu ex-amante.</p>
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