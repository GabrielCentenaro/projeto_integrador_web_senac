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
        <h1>Filmes de Ficção Científica</h1>
        <p>Viagens no tempo, robôs conscientes e a exploração do espaço. Prepare-se para questionar a realidade com os maiores clássicos e as mais novas visões do futuro da humanidade e da tecnologia.</p>
    </div>
  <div class="row g-4" id="accordionFiccao">

    <!-- Filme 1 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao1.jpg" class="card-img-top" alt="O Enigma de Outro Mundo">
        <div class="card-body text-center">
          <h5 class="card-title">O Enigma de Outro Mundo</h5>
          <p><strong>Ano:</strong> 1982</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=V0m6YCDzvK0" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes1">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 49m</p>
            <p><b>Onde Assistir:</b> Prime Video</p>
            <p><b>Enredo:</b> Na Antártida, um grupo isolado de cientistas norte-americanos encontra os restos congelados de um organismo alienígena. Quando a criatura assume a forma de um dos cachorros da base de pesquisas, os cientistas descobrem que ela pode simular a aparência de qualquer ser vivo. A equipe corre contra o tempo em uma batalha desesperada para destruir o extraterrestre antes que seja tarde demais.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 2 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao2.jpg" class="card-img-top" alt="2001: Uma Odisseia no Espaço">
        <div class="card-body text-center">
          <h5 class="card-title">2001: Uma Odisseia no Espaço</h5>
          <p><strong>Ano:</strong> 1968</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=7E9CD3Hucws" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like2" class="like-checkbox">
          <label for="like2" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes2">
            <p><b>Classificação:</b> Livre </p>
            <p><strong>Duração:</strong> 2h 29m</p>
            <p><b>Onde Assistir:</b> Hbo Max </p>
            <p><b>Enredo:</b> Desde a pré-história, um misterioso monolito negro parece emitir sinais de outra civilização interferindo no planeta Terra.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 3 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao3.jpg" class="card-img-top" alt="De Volta para o Futuro">
        <div class="card-body text-center">
          <h5 class="card-title">De Volta para o Futuro</h5>
          <p><strong>Ano:</strong> 1985</p>
           <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=qvsgGtivCgs" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like3" class="like-checkbox">
          <label for="like3" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes3">
            <p><b>Classificação:</b> 12 anos </p>
            <p><strong>Duração:</strong> 1h 56m</p>
            <p><b>Onde Assistir:</b> Globoplay</p>
            <p><b>Enredo:</b> O adolescente Marty McFly é transportado para o ano de 1955 quando uma experiência do excêntrico cientista Doc Brown é malsucedida. Marty viaja pelo tempo em um carro modificado e acaba conhecendo seus pais ainda jovens. O problema é que ele pode deixar de existir porque interferiu na rotina dos pais, que correm o risco de não se apaixonarem mais. Para complicar ainda mais a situação, Marty precisa voltar para casa a tempo de salvar o cientista.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 4 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao4.jpg" class="card-img-top" alt="Duna 2">
        <div class="card-body text-center">
          <h5 class="card-title">Duna 2</h5>
          <p><strong>Ano:</strong> 2024</p>
           <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=QqmbrvluQRA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like4" class="like-checkbox">
          <label for="like4" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes4">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 2h 46m</p>
            <p><b>Onde Assistir:</b> Hbo max</p>
            <p><b>Enredo:</b> Paul Atreides se une a Chani e aos Fremen enquanto busca vingança contra os conspiradores que destruíram sua família. Enfrentando uma escolha entre o amor de sua vida e o destino do universo, ele deve evitar um futuro terrível que só ele pode prever.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 5 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao5.jpg" class="card-img-top" alt="Star Wars: O Retorno do Jedi">
        <div class="card-body text-center">
          <h5 class="card-title">Star Wars: O Retorno do Jedi</h5>
          <p><strong>Ano:</strong> 1983</p>
           <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=o9ENFLalY8w" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like5" class="like-checkbox">
          <label for="like5" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes5">
            <p><b>Classificação:</b> Livre</p>
            <p><strong>Duração:</strong> 2h 11m</p>
            <p><b>Onde Assistir:</b> Disney+</p>
            <p><b>Enredo:</b> Luke Skywalker e seus amigos viajam para Tatooine e salvam seu amigo Han Solo do lorde do crime Jabba o Hutt. O Império Galático começou a construção de uma segunda Estrela da Morte, visando aniquilar a Aliança Rebelde, mas seu término está comprometido pela Frota Rebelde, que insiste em dar um fim ao Império. Neste meio tempo, Luke Skywalker luta para resgatar Vader, um ex-Jedi, de volta do lado sombrio da Força.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 6 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao6.jpg" class="card-img-top" alt="Logan">
        <div class="card-body text-center">
          <h5 class="card-title">Logan</h5>
          <p><strong>Ano:</strong> 2017</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=KPND6SgkN7Q" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like6" class="like-checkbox">
          <label for="like6" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes6">
            <p><b>Classificação:</b> 16 anos</p>
            <p><strong>Duração:</strong> 2h 17m</p>
            <p><b>Onde Assistir:</b> Disney+</p>
            <p><b>Enredo:</b> Em 2024, os mutantes estão em franco declínio, e as pessoas não sabem o real motivo. Uma organização está transformando as crianças mutantes em verdadeiras assassinas. Wolverine, cansado de tudo e a pedido de um cada vez mais enfraquecido Professor Xavier, precisa proteger a jovem e poderosa Laura Kinney, conhecida como X-23. Enquanto isso, o vilão Nathaniel Essex amplia seu projeto de destruição.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 7 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao7.jpg" class="card-img-top" alt="ET: O Extraterrestre">
        <div class="card-body text-center">
          <h5 class="card-title">ET: O Extraterrestre</h5>
          <p><strong>Ano:</strong> 1982</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=FkT-LM8JxCs" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like7" class="like-checkbox">
          <label for="like7" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes7">
            <p><b>Classificação:</b> Livre</p>
            <p><strong>Duração:</strong> 2h 00m</p>
            <p><b>Onde Assistir:</b> telecine</p>
            <p><b>Enredo:</b>Um alienígena inofensivo é esquecido na Terra e acaba sendo descoberto por um garoto chamado Elliott, que decide levá-lo para dentro de sua casa. Apesar das diferenças, os dois constroem uma grande amizade. Elliott apresenta a criatura para seu irmão mais velho, Michael, e sua irmã caçula, Gertie. As crianças decidem manter em segredo a existência do alienígena. No entanto, E.T. adoece e o governo precisa intervir para tentar salvar a vida do pequeno extraterrestre.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 8 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao8.jpg" class="card-img-top" alt="Akira">
        <div class="card-body text-center">
          <h5 class="card-title">Akira</h5>
          <p><strong>Ano:</strong> 1988</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=0zKXoazRf-Y" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like8" class="like-checkbox">
          <label for="like8" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes8">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 2h 04m</p>
            <p><b>Onde Assistir:</b> Netflix</p>
            <p><b>Enredo:</b> Uma enorme explosão fez com que Tóquio fosse destruída em 1988. Em seu lugar foi construída Neo Tóquio, que, em 2019, sofre com atentados terroristas por toda a cidade. Os amigos Kaneda e Tetsuo integram uma gangue de motoqueiros. Eles disputam rachas violentos com uma gangue rival, os Palhaços, até que um dia Tetsuo encontra Takashi, uma estranha criança com poderes que fugiu do hospital onde era mantido como cobaia.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 9 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao9.jpg" class="card-img-top" alt="Preso na Escuridão">
        <div class="card-body text-center">
          <h5 class="card-title">Preso na Escuridão</h5>
          <p><strong>Ano:</strong> 1997</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=cF9BRZdD9qo" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like9" class="like-checkbox">
          <label for="like9" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes9">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 57m</p>
            <p><b>Onde Assistir:</b> Youtube</p>
            <p><b>Enredo:</b> Cesar, um rapaz bonito de 25 anos, tinha tudo, uma carreira de sucesso, carros caros, uma casa de solteiro e uma sequência interminável de mulheres bonitas e dispostas. De repente, ele é jogado em um estranho mistério psicológico depois que um acidente de carro lhe deixa com o rosto cicatrizado e o coloca na prisão.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 10 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao10.jpg" class="card-img-top" alt="A Chegada">
        <div class="card-body text-center">
          <h5 class="card-title">A Chegada</h5>
          <p><strong>Ano:</strong> 2016</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=rNciXGzYZms" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like10" class="like-checkbox">
          <label for="like10" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes10">
            <p><b>Classificação:</b> 10 anos</p>
            <p><strong>Duração:</strong> 1h 56m</p>
            <p><b>Onde Assistir:</b> Prime Video</p>
            <p><b>Enredo:</b> Naves alienígenas chegam nas principais cidades do mundo. Com a intenção de se comunicarem com os visitantes, uma linguista e um militar são chamados para decifrarem as estranhas mensagens dos visitantes.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 11 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao11.jpg" class="card-img-top" alt="Star Wars: O Despertar da Força">
        <div class="card-body text-center">
          <h5 class="card-title">Star Wars: O Despertar da Força</h5>
          <p><strong>Ano:</strong> 2015</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=4r0287tUEgk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like11" class="like-checkbox">
          <label for="like11" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes11">
            <p><b>Classificação:</b> 12 anos</p>
            <p><strong>Duração:</strong> 2h 16m</p>
            <p><b>Onde Assistir:</b> Disney+</p>
            <p><b>Enredo:</b> UA queda de Darth Vader e do Império levou ao surgimento de uma nova força sombria: a Primeira Ordem. Eles procuram o jedi Luke Skywalker, desaparecido. A resistência tenta desesperadamente encontrá-lo antes para salvar a galáxia.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 12 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao12.jpg" class="card-img-top" alt="Ex Machina: Instinto Artificial">
        <div class="card-body text-center">
          <h5 class="card-title">Ex Machina: Instinto Artificial</h5>
          <p><strong>Ano:</strong> 2014</p>
           <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=54nzsdLPs9I" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like12" class="like-checkbox">
          <label for="like12" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes12">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 48m</p>
            <p><b>Onde Assistir:</b> Prime Video</p>
            <p><b>Enredo:</b> Um jovem programador chamado Caleb ganha um concurso e recebe a oportunidade de testar uma inteligência artificial criada por Nathan, um brilhante e recluso bilionário. Mas conforme os testes progridem, Caleb descobre que essa inteligência artificial é tão sofisticada e imprevisível que ele não sabe mais em quem confiar.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao13.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Blade Runner 2049</h5>
          <p><strong>Ano:</strong> 2017</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=xGwe7D0RKWc" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like13" class="like-checkbox">
          <label for="like13" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes13">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 2h 43m</p>
            <p><b>Onde Assistir:</b> Prime Video</p>
            <p><b>Enredo:</b> Após descobrir um segredo que ameaça o que resta da sociedade, um novo policial parte em busca de Rick Deckard, desaparecido há 30 anos.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao14.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Planeta dos Macacos: O Reinado</h5>
          <p><strong>Ano:</strong> 2024</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=NmTPDA15lPA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like14" class="like-checkbox">
          <label for="like14" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes14">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 2h 25m</p>
            <p><b>Onde Assistir:</b> Disney + </p>
            <p><b>Enredo:</b> Muitas sociedades de macacos cresceram desde quando César levou seu povo a um oásis, enquanto os humanos foram reduzidos a sobreviver e se esconder nas sombras. Um líder macaco começa a escravizar outros grupos para encontrar tecnologia humana, enquanto um jovem macaco, que viu seu clã ser capturado, embarca em uma viagem para encontrar a liberdade, sendo uma jovem humana a chave para todos.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao15.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Alien: Romulus</h5>
          <p><strong>Ano:</strong> 2024</p>
           <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=-Eu7XVppK6Q" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like15" class="like-checkbox">
          <label for="like15" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes15">
            <p><b>Classificação:</b> 16 anos</p>
            <p><strong>Duração:</strong> 1h 59m</p>
            <p><b>Onde Assistir:</b> Diney +</p>
            <p><b>Enredo:</b> Um grupo de jovens colonizadores espaciais se aventuram nas profundezas de uma estação espacial abandonada. Lá, eles descobrem uma forma de vida aterrorizante, forçando-os a lutar por sua sobrevivência.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao16.jpg">
        <div class="card-body text-center">
         <h5 class="card-title">Jogador Nº 1</h5>
          <p><strong>Ano:</strong> 2018</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=yulwIjJ-C4Q" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like16" class="like-checkbox">
          <label for="like16" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes16">
            <p><b>Classificação:</b> 12 anos</p>
            <p><strong>Duração:</strong> 2h 20m</p>
            <p><b>Onde Assistir:</b> HBO MAX</p>
            <p><b>Enredo:</b> Em 2045, Wade Watts, assim como o resto da humanidade, prefere a realidade virtual do jogo OASIS ao mundo real. James Halliday, o excêntrico criador do jogo, morre e deixa sua fortuna inestimável para a primeira pessoa que descobrir a chave de um quebra-cabeça diabólico que ele arquitetou. Para vencer, Watts precisa abandonar a existência virtual e experimentar o amor e a realidade.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao17.jpg">
        <div class="card-body text-center">
         <h5 class="card-title">Distrito 9</h5>
          <p><strong>Ano:</strong> 2009 </p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=DyLUwOcR5pk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like17" class="like-checkbox">
          <label for="like17" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes17">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 52m</p>
            <p><b>Onde Assistir:</b> HBO MAX</p>
            <p><b>Enredo:</b>Alienígenas chegam à Terra em busca de refúgio e passam a viver separados dos humanos em uma área na África do Sul chamada Distrito 9. Eles são comandados pela multinacional United, que não se importa com o bem-estar dos visitantes, mas se dispõe a tudo para dominar a tecnologia que eles possuem. Quando um agente em campo contrai um vírus que altera o seu DNA, o distrito passa a ser o único lugar em que ele pode se esconder.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao18.jpg">
        <div class="card-body text-center">
         <h5 class="card-title">Robocop - O Policial do Futuro</h5>
          <p><strong>Ano:</strong> 1987 </p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=IqvRDhW-XVA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like18" class="like-checkbox">
          <label for="like18" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes18">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 42m</p>
            <p><b>Onde Assistir:</b> Prime Video </p>
            <p><b>Enredo:</b>Policial morto em combate é transformado em ciborgue ultrassofisticado por cientistas da empresa que controla a força policial de Detroit. Apesar da memória apagada, lembranças persistentes o levam a buscar vingança.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao19.jpg">
        <div class="card-body text-center">
         <h5 class="card-title">Estranho Passageiro - Sputnik</h5>
          <p><strong>Ano:</strong> 2020</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=RoTLGDUqVG8" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like19" class="like-checkbox">
          <label for="like19" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes19">
            <p><b>Classificação:</b> 16 anos</p>
            <p><strong>Duração:</strong> 1h 53m</p>
            <p><b>Onde Assistir:</b> Prime Video </p>
            <p><b>Enredo:</b>No dia 5 de novembro de 1983, uma espaçonave soviética colide com a Terra. Surpreendentemente, um dos cosmonautas sobrevive ao acidente sem praticamente um arranhão. No entanto, ele carrega uma criatura alienígena em seu corpo.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ficção posters/ficcao20.jpg">
        <div class="card-body text-center">
         <h5 class="card-title">Cidade das Sombras (City of Ember</h5>
          <p><strong>Ano:</strong> 2008 </p>
           <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=CeHf7UhHpmE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like20" class="like-checkbox">
          <label for="like20" class="like-label">&#10084;</label>
          </div>
        </div>
          <div class="collapse mt-2" id="detalhes20">
            <p><b>Classificação:</b> 14 anos</p>
            <p><strong>Duração:</strong> 1h 30m</p>
            <p><b>Onde Assistir:</b> Prime Video </p>
            <p><b>Enredo:</b>A cidade subterrânea de Ember foi criada por um grupo de pesquisadores com o objetivo de salvar a população de uma futura destruição. Mantido por um grande gerador de luzes brilhantes, o lugar fica ameaçado quando ele começa a falhar, e os recursos chegam ao fim. Como Ember está a muitos quilômetros da superfície, cabe aos jovens Doon e Lina desvendar pistas misteriosas e salvar a civilização.</p>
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