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

/* === NOVO CARD DE CABEÇALHO (Estilo do card da Home) === */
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
        <h1>Filmes de Ação</h1>
        <p>Prenda a respiração e prepare-se para a adrenalina! Encontre aqui, os melhores filmes de lutas, explosões e perseguições, de tirar o fôlego.</p>
    </div>
  <div class="row g-4" id="accordionAcao">


    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao1.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Ilha de Cachorros</h5>
          <p><strong>Ano:</strong> 2018</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=RQA_k97LO9E" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes1">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 1h 42m</p>
            <p><strong>Onde Assistir:</strong> Disney+</p>
            <p><strong>Enredo:</strong> Atari Kobayashi é um garoto japonês de 12 anos de idade. Ele mora na cidade de Megasaki, sob tutela do corrupto prefeito Kobayashi. O político aprova uma nova lei que proíbe os cachorros de morarem no local, fazendo com que todos os animais sejam enviados a uma ilha vizinha repleta de lixo. Mas o pequeno Atari não aceita se separar do cachorro Spots. Ele convoca os amigos, rouba um jato em miniatura e parte em busca de seu fiel amigo. A aventura</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
          </div>
        </div>
      </div>
    </div>


    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao2.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Avatar: O Caminho da Água</h5>
          <p><strong>Ano:</strong> 2022</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=x5pZI-DmtrE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like2" class="like-checkbox">
          <label for="like2" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes2">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 3h 12m</p>
            <p><strong>Onde Assistir:</strong> Disney+</p>
            <p><strong>Enredo:</strong> Após formar uma família, Jake Sully e Ney'tiri fazem de tudo para ficarem juntos. No entanto, eles devem sair de casa e explorar as regiões de Pandora quando uma antiga ameaça ressurge, e Jake deve travar uma guerra difícil contra os humanos.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 3 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao3.jpg" class="card-img-top" alt="Alvo Duplo (John Woo)">
        <div class="card-body text-center">
          <h5 class="card-title">Alvo Duplo (John Woo)</h5>
          <p><strong>Ano:</strong> 1986</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=xIZvsIlWRPw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like3" class="like-checkbox">
          <label for="like3" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes3">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 35m</p>
            <p><strong>Onde Assistir:</strong> Plex</p>
            <p><strong>Enredo:</strong> Sung Tse-Ho e Sung Tse-Kit são dois irmãos em lados distintos da lei. Kit é um policial de Hong Kong e Ho pertence a um violento sindicato do crime. Apesar das diferenças, ambos são muito unidos porque Kit desconhece a verdade sobre o "trabalho" do irmão. Ho, por sua vez, está disposto a largar o crime, mas antes tem que fazer um último serviço, porém, o plano fracassa e ele é preso. Depois de cumprir pena, Ho tenta levar uma vida honesta como motorista de táxi. Mas o destino o coloca frente a frente com os antigos empregadores e com seu rancoroso irmão.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 4 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao4.jpg" class="card-img-top" alt="007 Contra Goldfinger">
        <div class="card-body text-center">
          <h5 class="card-title">007 Contra Goldfinger</h5>
          <p><strong>Ano:</strong> 1964</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=xIZvsIlWRPw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like4" class="like-checkbox">
          <label for="like4" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes4">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 50m</p>
            <p><strong>Onde Assistir:</strong> apple tv</p>
            <p><strong>Enredo:</strong> Um criminoso magnata chamado Goldfinger tem como objetivo destruir uma reserva de ouro americana. Com a ajuda da bela Jill, secretária do vilão, o agente mais famoso do cinema se infiltra para descobrir detalhes do plano e interromper o ataque.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 5 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao5.jpg" class="card-img-top" alt="Indiana Jones: Os Caçadores da Arca Perdida">
        <div class="card-body text-center">
          <h5 class="card-title">Indiana Jones: Os Caçadores da Arca Perdida</h5>
          <p><strong>Ano:</strong> 1981</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=G_wcEapEkpM" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like5" class="like-checkbox">
          <label for="like5" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes5">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 55m</p>
            <p><strong>Onde Assistir:</strong> paramount plus</p>
            <p><strong>Enredo:</strong> O arqueólogo Indiana Jones precisa encontrar a Arca da Aliança, uma relíquia bíblica que contém os dez mandamentos. Como o portador do artefato se torna invencível, os nazistas também vão fazer de tudo para adquirir esse precioso objeto.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 6 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao6.jpg" class="card-img-top" alt="Missão Impossível: Acerto de Contas 8">
        <div class="card-body text-center">
          <h5 class="card-title">Missão Impossível: Acerto de Contas </h5>
          <p><strong>Ano:</strong> 2025</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=9KBi8_IOpcg" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like6" class="like-checkbox">
          <label for="like6" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes6">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 2h 49m</p>
            <p><strong>Onde Assistir:</strong> Prime video</p>
            <p><strong>Enredo:</strong> Ethan Hunt enfrenta uma ameaça global enquanto precisa resolver um conflito interno de sua equipe.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 7 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao7.jpg" class="card-img-top" alt="Agente Oculto">
        <div class="card-body text-center">
          <h5 class="card-title">Agente Oculto</h5>
          <p><strong>Ano:</strong> 2022</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=bsRwoMfiQI8" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like7" class="like-checkbox">
          <label for="like7" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes7">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 2h 02m</p>
            <p><strong>Onde Assistir:</strong> Netflix</p>
            <p><strong>Enredo:</strong> O agente mais valioso da CIA, cuja identidade é desconhecida, descobre segredos da agência e desencadeia uma caçada global por assassinos libertados por seu ex-colega.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 8 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao8.jpg" class="card-img-top" alt="Twisters">
        <div class="card-body text-center">
          <h5 class="card-title">Twisters</h5>
          <p><strong>Ano:</strong> 2024</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=wdok0rZdmx4" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like8" class="like-checkbox">
          <label for="like8" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes8">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 2h 02m</p>
            <p><strong>Onde Assistir:</strong> Hbo Max </p>
            <p><strong>Enredo:</strong> Dois caçadores de tempestades arriscam suas vidas na tentativa de testar um sistema experimental de alerta meteorológico.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 9 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao9.jpg" class="card-img-top" alt="Top Gun: Maverick">
        <div class="card-body text-center">
          <h5 class="card-title">Top Gun: Maverick</h5>
          <p><strong>Ano:</strong> 2022</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=qSqVVswa420" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like9" class="like-checkbox">
          <label for="like9" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes9">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 2h 11m</p>
            <p><strong>Onde Assistir:</strong> Paramount plus</p>
            <p><strong>Enredo:</strong> Depois de mais de 30 anos de serviço como um dos principais aviadores da Marinha, Pete "Maverick" Mitchell está de volta, rompendo os limites como um piloto de testes corajoso. No mundo contemporâneo das guerras tecnológicas, Maverick enfrenta drones e prova que o fator humano ainda é essencial.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 10 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao10.jpg" class="card-img-top" alt="Headshot">
        <div class="card-body text-center">
          <h5 class="card-title">Headshot</h5>
          <p><strong>Ano:</strong> 2016</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=uDQFd1iQyjw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like10" class="like-checkbox">
          <label for="like10" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes10">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 1h 57m</p>
            <p><strong>Onde Assistir:</strong> Netflix</p>
            <p><strong>Enredo:</strong> Ao acordar de um longo coma, lembranças violentas colocam em perigo a vida de um jovem misterioso e da médica que o salvou.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 11 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao11.jpg" class="card-img-top" alt="Guerra Sem Regras">
        <div class="card-body text-center">
          <h5 class="card-title">Guerra Sem Regras</h5>
          <p><strong>Ano:</strong> 2024</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=qsSbWjn5pPI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like11" class="like-checkbox">
          <label for="like11" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes11">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 2h 02m</p>
            <p><strong>Onde Assistir:</strong> Prime video</p>
            <p><strong>Enredo:</strong>A história da primeira organização de forças especiais, formada durante a Segunda Guerra pelo primeiro-ministro britânico Winston Churchill e um pequeno grupo de oficiais militares. A unidade de combate ultrassecreta, composta por uma heterogênea equipe de insubordinados e rebeldes, deve enfrentar uma audaciosa missão contra os nazistas lançando mão de técnicas não convencionais e nada cavalheirescas.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 12 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao12.jpg" class="card-img-top" alt="Bailarina: Do Universo de John Wick">
        <div class="card-body text-center">
          <h5 class="card-title">Bailarina: Do Universo de John Wick</h5>
          <p><strong>Ano:</strong> 2025</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=EPf9rNjbBpw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like12" class="like-checkbox">
          <label for="like12" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes12">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 2h 05m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Treinada nas tradições assassinas dos Ruska Roma, Eve Macarro enfrenta um exército de assassinos em busca de vingança contra os responsáveis pela morte de seu pai.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Fechar</button>
          </div>
        </div>
      </div>
    </div>

     <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao50.jpg" class="card-img-top" alt="Batman: O Cavaleiro das Trevas">
        <div class="card-body text-center">
          <h5 class="card-title">Batman: O Cavaleiro das Trevas</h5>
          <p><strong>Ano:</strong> 2008</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes50">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=8sB1HTghkg4" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like50" class="like-checkbox">
          <label for="like50" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes50">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 2h 32m</p>
            <p><strong>Onde Assistir:</strong> Hbo Max </p>
            <p><strong>Enredo:</strong> Batman tem conseguido manter a ordem em Gotham com a ajuda de Jim Gordon e Harvey Dent. No entanto, um jovem e anárquico criminoso, conhecido apenas como Coringa, pretende testar o Cavaleiro das Trevas e mergulhar a cidade em um verdadeiro caos.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes50">Fechar</button>
          </div>
        </div>
      </div>
    </div>

     <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao14.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Trem-Bala</h5>
          <p><strong>Ano:</strong> 2022</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=HQpEMjKWDg4" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like14" class="like-checkbox">
          <label for="like14" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes14">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 2h 06m</p>
            <p><strong>Onde Assistir:</strong> Netflix </p>
            <p><strong>Enredo:</strong> Em um trem-bala indo rapidamente de Tóquio a Morioka, cinco assassinos profissionais descobrem que possuem o mesmo objetivo</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
          </div>
        </div>
      </div>
    </div>

     <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao35.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Superman: O Filme</h5>
          <p><strong>Ano:</strong> 1978</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes35">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=bHw39LmnRJU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like35" class="like-checkbox">
          <label for="like35" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes35">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 2h 23m</p>
            <p><strong>Onde Assistir:</strong>Hbo Max</p>
            <p><strong>Enredo:</strong> Pouco antes da destruição do planeta Krypton, o cientista Jor-El envia seu pequeno filho Kal-El em uma nave espacial à Terra. Criado pelos agricultores Jonathan e Martha Kent, ele recebe o nome de Clark. Em Metrópolis, onde trabalha como repórter, ele tenta impedir os planos nefastos de Lex Luthor.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes35">Fechar</button>
          </div>
        </div>
      </div>
    </div>


     <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao16.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Fúria Primitiva</h5>
          <p><strong>Ano:</strong> 2024</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=oSdv5mB0Xm4" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like16" class="like-checkbox">
          <label for="like16" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes16">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 2h 01m</p>
            <p><strong>Onde Assistir:</strong> Hbo Max </p>
            <p><strong>Enredo:</strong> Após anos de raiva reprimida, um lutador descobre uma maneira de se infiltrar no enclave da elite. Ele logo embarca em uma campanha explosiva de vingança para acertar as contas com os homens que tiraram tudo dele.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao60.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Ghosted: Sem Resposta</h5>
          <p><strong>Ano:</strong> 2023 </p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes60">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=qZzSVYghUcw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like60" class="like-checkbox">
          <label for="like60" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes60">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 56m</p>
            <p><strong>Onde Assistir:</strong> Apple Tv </p>
            <p><strong>Enredo:</strong>O corretíssimo Cole se apaixona pela enigmática Sadie, mas logo enfrenta a chocante descoberta de que ela é uma agente secreta. Antes que eles possam decidir se terão ou não um segundo encontro, Cole e Sadie são arrastados para uma aventura internacional para salvar o mundo.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes60">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao61.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Rambo: Programado para Matar</h5>
          <p><strong>Ano:</strong> 1982 </p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes61">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=stWutFvRWo0" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like61" class="like-checkbox">
          <label for="like61" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes61">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 33m</p>
            <p><strong>Onde Assistir:</strong> Prime Video </p>
            <p><strong>Enredo:</strong>Um veterano da Guerra do Vietnã usa todo seu treinamento e agressividade exercitada nos campos de batalha quando é preso e torturado por policiais.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes61">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao62.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Esquema de Risco: Operação Fortune</h5>
          <p><strong>Ano:</strong> 2023 </p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes62">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=bfz4jClqDRw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like62" class="like-checkbox">
          <label for="like62" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes62">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 54m</p>
            <p><strong>Onde Assistir:</strong> Prime Video </p>
            <p><strong>Enredo:</strong>O espião Fortune deve impedir a venda de uma tecnologia mortal administrada por um grande negociador de armas. Para isso, ele se junta a um time de elite, incluindo a maior estrela de Hollywood.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes62">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Ação posters/acao63.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Kick-Ass - Quebrando Tudo</h5>
          <p><strong>Ano:</strong> 2010 </p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes63">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=2rpXHqnGDXo" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like63" class="like-checkbox">
          <label for="like63" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes63">
            <p><strong>Classificação:</strong> 18 anos</p>
            <p><strong>Duração:</strong> 1h 57m</p>
            <p><strong>Onde Assistir:</strong> Prime Video </p>
            <p><strong>Enredo:</strong>Usando sua paixão por histórias em quadrinhos, o adolescente Dave Lizewski decide se reinventar como super-herói, apesar da total falta de poderes especiais. O adolescente arruma uma fantasia, batiza-se de "Kick-Ass" e começa a combater o crime com a ajuda de amigos justiceiros.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes63">Fechar</button>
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