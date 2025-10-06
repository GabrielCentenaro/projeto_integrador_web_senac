<?php include_once("includes/menu.php"); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Kal-El - Filmes Cult</title>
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
        <h1>Filmes Cult</h1>
        <p>Prepare-se para filmes que transcendem o cinema! Esta seleção apresenta obras clássicas com narrativas complexas e visuais distintos e cativantes. </p>
    </div>
  <div class="row g-4" id="accordionCult">

    <!-- Filme 1 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult1.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">Metrópolis</h5>
          <p><strong>Ano:</strong> 1927</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=gdtZv3XROnc" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes1">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 2h 33m</p>
            <p><strong>Onde Assistir:</strong> plex</p>
            <p><strong>Enredo:</strong> Na noite de estreia de sua peça, um jovem escritor se depara com uma senhora misteriosa que desesperadamente pede para que ele volte para ela. Após alguns anos, ele descobre que ela foi uma conceituada atriz do início do século. Obcecado, ele decide viajar no tempo usando a hipnose para encontrá-la.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 2 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult2.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">Casablanca</h5>
           <p><strong>Ano:</strong> 1942</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=BkL9l7qovsE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like2" class="like-checkbox">
          <label for="like2" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes2">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 1h 42m</p>
            <p><strong>Onde Assistir:</strong> Hbo Max</p>
            <p><strong>Enredo:</strong> Durante a Segunda Guerra, um exilado norte-americano encontra refúgio na cidade de Casablanca, no Marrocos, e passa a administrar uma casa noturna. Ele reencontra uma antiga paixão, que agora está casada e precisa de ajuda para fugir dos nazistas.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 3 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult3.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">O Sétimo Selo</h5>
          <p><strong>Ano:</strong> 1957</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=-EO5rcd1Pys" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like3" class="like-checkbox">
          <label for="like3" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes3">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 1h 36m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Após dez anos, um cavaleiro retorna das Cruzadas e encontra o país devastado pela Peste Negra. Sua fé em Deus é sensivelmente abalada e, enquanto reflete sobre o significado da vida, a Morte surge à sua frente querendo levá-lo, pois chegou sua hora. Objetivando ganhar tempo, convida-a para um jogo de xadrez que decidirá se ele parte com ela ou não. Tudo depende da sua vitória no jogo e a Morte concorda com o desafio, já que não perde nunca.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 4 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult4.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">O Gabinete do Dr. Caligari</h5>
          <p><strong>Ano:</strong> 1920</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=IAtpxqajFak" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like4" class="like-checkbox">
          <label for="like4" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes4">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 1h 11m</p>
            <p><strong>Onde Assistir:</strong> Telecine</p>
            <p><strong>Enredo:</strong> Em um pequeno vilarejo da fronteira holandesa, um misterioso hipnotizador, Dr. Caligari, chega acompanhado do sonâmbulo Cesare que, supostamente, estaria adormecido por 23 anos. À noite, Cesare perambula pela cidade, concretizando as previsões funestas do seu mestre, o Dr. Caligari.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 5 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult5.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">Psicose</h5>
          <p><strong>Ano:</strong> 1960</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=DTJQfFQ40lI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like5" class="like-checkbox">
          <label for="like5" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes5">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 49m</p>
            <p><strong>Onde Assistir:</strong> Telecine</p>
            <p><strong>Enredo:</strong> Após roubar 40 mil dólares para se casar com o namorado, uma mulher foge durante uma tempestade e decide passar a noite em um hotel que encontra pelo caminho. Ela conhece o educado e nervoso proprietário do estabelecimento, Norman Bates, um jovem com um interesse em taxidermia e com uma relação conturbada com sua mãe. O que parece ser uma simples estadia no local se torna uma verdadeira noite de terror.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 6 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult6.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">Touro Indomável</h5>
         <p><strong>Ano:</strong> 1980</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=F2UKuKxCJqc" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like6" class="like-checkbox">
          <label for="like6" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes6">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 2h 09m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> O filme conta a história de um boxeador de peso médio e suas vitórias até ter a sua primeira oportunidade de ser campeão da sua categoria. Ele se apaixona por uma linda garota do Bronx, mas a incapacidade de expressar seus sentimentos eventualmente atrapalha sua vida profissional, o que lhe custa tudo.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 7 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult7.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">O Jovem Frankenstein</h5>
          <p><strong>Ano:</strong> 1974</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=UsOnSlh7Lns" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like7" class="like-checkbox">
          <label for="like7" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes7">
            <p><strong>Classificação:</strong> 10 anos</p>
            <p><strong>Duração:</strong> 1h 46m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Em uma faculdade de Medicina nos Estados Unidos, o Dr. Frederick Frankenstein dá aula sobre o sistema nervoso central. Um estudante lhe pergunta das pesquisas de Victor Frankenstein, seu avô, e ele afirma que aquele trabalho era insano. Ao descobrir que recebeu de herança um castelo na Transilvânia, Frederick viaja até lá, e lê o livro deixado por seu antecessor sobre suas experiências em reanimar mortos. Apesar de cético, o médico decide colocar a teoria do avô em prática.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 8 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult8.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">A Bela e a Fera</h5>
         <p><strong>Ano:</strong> 1946</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=IsXkv1mpRUk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like8" class="like-checkbox">
          <label for="like8" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes8">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 36m</p>
            <p><strong>Onde Assistir:</strong> Youtube</p>
            <p><strong>Enredo:</strong> La Belle et La Bête é um filme franco-luxemburguês de 1946, dirigido pelo intelectual e poeta surrealista Jean Cocteau. O escritor de Les Enfants Terribles adaptou o conto homônimo de Jeanne-Marie Leprince de Beaumont, escrito na França em 1740.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 9 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult9.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">Luzes da Cidade</h5>
          <p><strong>Ano:</strong> 1931</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=7vl7F8S4cpQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like9" class="like-checkbox">
          <label for="like9" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes9">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 27m</p>
            <p><strong>Onde Assistir:</strong> Telecine</p>
            <p><strong>Enredo:</strong>Vagabundo se apaixona por florista cega prestes a ser despejada com a avó. Após várias tentativas fracassadas de ajudá-las, ele salva um milionário bêbado que o recompensa, permitindo-lhe mudar a vida da florista para sempre.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 10 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult10.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">O Homem Elefante</h5>
          <p><strong>Ano:</strong> 1980</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=AF9gNKJi79g" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like10" class="like-checkbox">
          <label for="like10" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes10">
            <p><strong>Classificação:</strong> 10 anos</p>
            <p><strong>Duração:</strong> 2h 04m</p>
            <p><strong>Onde Assistir:</strong> Youtube</p>
            <p><strong>Enredo:</strong>John Merrick nasceu desfigurado e parecia estar condenado a uma triste existência como atração de um show de aberrações. Porém, um cirurgião londrino o introduziu à sociedade. Apesar de suas dolorosas experiências, Merrick é gentil e inteligente e se torna convidado frequente nos salões vitorianos, mas precisa cobrir totalmente as feições deformadas.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 11 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult11.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">Relíquia Macabra</h5>
          <p><strong>Ano:</strong> 1941</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=Yv-BPuqhW9U" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like11" class="like-checkbox">
          <label for="like11" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes11">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 41m</p>
            <p><strong>Onde Assistir:</strong> Apple Tv</p>
            <p><strong>Enredo:</strong>Um detetive cínico se envolve em uma perigosa missão pela busca de uma estatueta preta do século 16 de valor incalculável. Depois que seu parceiro é assassinado, o detetive enfrenta policiais furiosos, uma mulher sedutora e vilões excêntricos.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 12 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult12.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">Nosferatu</h5>
          <p><strong>Ano:</strong> 1922</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=ZxlJxDr26mM" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like12" class="like-checkbox">
          <label for="like12" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes12">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 1h 34m</p>
            <p><strong>Onde Assistir:</strong> Plex</p>
            <p><strong>Enredo:</strong>O corretor de imóveis Hutter precisa vender um castelo cujo proprietário é o excêntrico conde Graf Orlock. O conde, na verdade, é um vampiro milenar que espalha o terror na região de Bremen, na Alemanha e se interessa por Ellen, a mulher de Hutter.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 13 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult13.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">Dr. Fantástico</h5>
          <p><strong>Ano:</strong> 1964</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=jPU1AYTxwg4" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like13" class="like-checkbox">
          <label for="like13" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes13">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 35m</p>
            <p><strong>Onde Assistir:</strong> Telecine</p>
            <p><strong>Enredo:</strong>Um general insano que acredita que os comunistas planejam dominar o mundo dá ordens para bombardear a Rússia, iniciando processo de guerra nuclear. Ao mesmo tempo, o presidente e seus assessores do Pentágono tentam desesperadamente parar o processo.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 14 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult14.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">Cidadão Kane</h5>
          <p><strong>Ano:</strong> 1941</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=8dxh3lwdOFw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like14" class="like-checkbox">
          <label for="like14" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes14">
            <p><strong>Classificação:</strong> 10 anos</p>
            <p><strong>Duração:</strong> 1h 59m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong>Um jornalista investiga o significado de "rosebud", última palavra do magnata da imprensa Charles Foster Kane. Através de flashbacks e entrevistas com pessoas próximas, ele reconstrói a vida do poderoso homem que construiu um império midiático.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
          </div>
        </div>
      </div>
    </div>

     <!-- Filme 15 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult15.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">Eraserhead</h5>
          <p><strong>Ano:</strong> 1977</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=7WAzFWu2tVw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like15" class="like-checkbox">
          <label for="like15" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes15">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 1h 29m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong>Henry e Mary têm um bebê que nasceu prematuro e é desumano. Quando a mãe os abandona por não conseguir suportar seu terrível aspecto, Henry deve se esforçar para cumprir seu papel de pai solteiro.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 16 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult16.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">O Terceiro Homem</h5>
          <p><strong>Ano:</strong> 1949</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=r9yyDEDGlr0" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like16" class="like-checkbox">
          <label for="like16" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes16">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 44m</p>
            <p><strong>Onde Assistir:</strong> YouTube</p>
            <p><strong>Enredo:</strong>Um escritor americano chega a Viena, após a Segunda Guerra, e descobre que seu amigo Harry Lime foi morto sob circunstâncias misteriosas. Ele passa a investigar o caso e descobre várias inconsistências nas explicações dos amigos de Harry.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult17.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">O Grande Ditador</h5>
          <p><strong>Ano:</strong> 1940</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=i1C6qZVeFtA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like17" class="like-checkbox">
          <label for="like17" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes17">
            <p><strong>Classificação:</strong> Livre </p>
            <p><strong>Duração:</strong> 2h 05m</p>
            <p><strong>Onde Assistir:</strong> TeleCine </p>
            <p><strong>Enredo:</strong>Um barbeiro judeu passa anos em um hospital do exército se recuperando de suas feridas após ter servido na guerra, sem saber do crescimento de poder do ditador fascista Adenóide Hynkel e suas políticas antissemitas. Quando o barbeiro retorna ao seu bairro tranquilo, ele fica atordoado com as mudanças brutais e, de forma imprudente, se une a uma menina bonita e seus vizinhos para se rebelar.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult18.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">A Paixão de Joana d'Arc</h5>
          <p><strong>Ano:</strong> 1928</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=MgNOAPO1-AU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like18" class="like-checkbox">
          <label for="like18" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes18">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 54m</p>
            <p><strong>Onde Assistir:</strong> TeleCine </p>
            <p><strong>Enredo:</strong>A jovem camponesa Joana D'Arc é condenada à morte por ter liderado o povo francês contra o exército invasor inglês, dizendo que foi inspirada por Jesus e São Miguel. Ela passa suas últimas horas de vida capturada e torturada pelos ingleses.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult19.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">Um Corpo que Cai</h5>
          <p><strong>Ano:</strong> 1958 </p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=t9y8uKH92Nw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like19" class="like-checkbox">
          <label for="like19" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes19">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 2h 08m</p>
            <p><strong>Onde Assistir:</strong> Telecine </p>
            <p><strong>Enredo:</strong>O detetive aposentado John Scottie sofre de um terrível medo de alturas. Certo dia, um amigo pede a John que siga sua esposa. Ele aceita a tarefa e começa a segui-la por toda parte. Ela demonstra uma estranha atração por lugares altos, levando o detetive a enfrentar seus piores medos. John começa a acreditar que a mulher é louca, com possíveis tendências suicidas, quando algo estranho acontece nesta missão.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Cult posters/cult20.jpg" class="card-img-top">
        <div class="card-body text-center">
          <h5 class="card-title">Sétimo Céu</h5>
          <p><strong>Ano:</strong> 1927 </p>
           <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=tao7YcAkQGE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like20" class="like-checkbox">
          <label for="like20" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes20">
            <p><strong>Classificação:</strong> Livre </p>
            <p><strong>Duração:</strong> 2h 00m</p>
            <p><strong>Onde Assistir:</strong> YouTube</p>
            <p><strong>Enredo:</strong>acompanha Chico, um trabalhador dos esgotos de Paris, que encontra Diane, uma jovem abusada, e a salva da polícia, abrigando-a em seu apartamento no sétimo andar, o "sétimo céu.</p>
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