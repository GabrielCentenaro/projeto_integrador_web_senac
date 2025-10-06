<?php include_once("includes/menu.php"); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Kal-El | Lançamentos 2025</title>
<link href="https://cdn.jsdelivr-net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&display=swap" rel="stylesheet">
<style>
/* Fundo cinza */
body {
    background-color: #d1d5db;
    font-family: 'Oswald', sans-serif;
    min-height: 100vh;
}

/* O BLOCO H2 FOI MANTIDO POR ENQUANTO, MAS O NOVO CARD É RECOMENDADO */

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
/* ========================================================= */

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
        <h1>As Próximas Estreias do Cinema</h1>
       <p>Fique por dentro dos filmes mais esperados! Do épico de super-heróis à dramas, premiados! Marque no calendário, os lançamentos que não pode perder.</p>
    </div>
    <div class="row g-4 justify-content-center"> 

 <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-1.jpg" class="card-img-top" alt="The Smashing Machine">
            <div class="card-body text-center">
                <h5 class="card-title">Coração de Lutador: The Smashing Machine</h5>
                <p><strong>Estreia:</strong> 2 de outubro de 2025 </p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=ScLC4d17x3o" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like1" class="like-checkbox">
                        <label for="like1" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes1">
                    <p><b>Direção:</b> Benny Safdie</p>
                    <p><strong>Elenco:</strong> Dwayne Johnson (Mark Kerr), Emily Blunt (Dawn Staples)</p>
                    <p><b>Gênero:</b> Drama Biográfico, Esporte</p>
                    <p><strong>Duração:</strong> 2h 3m</p>
                    <p><b>Enredo:</b>A dualidade do atleta Mark Kerr que publicamente coleciona vitórias e prêmios, mas no íntimo lida com batalhas pessoais profundas, como o vício em opioides</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
                </div>
            </div>
        </div>
    </div>

     <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-3.jpg" class="card-img-top">
            <div class="card-body text-center">
                <h5 class="card-title">Se Não Fosse Você</h5>
                <p><strong>Estreia:</strong> 23 de outubro de 2025</p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=Db9ggTY5HxY" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like2" class="like-checkbox">
                        <label for="like2" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes2">
                    <p><b>Direção:</b>Josh Boone</p>
                    <p><strong>Elenco:</strong>Allison Williams (Morgan), Mckenna Grace (Clara), Dave Franco (Jonah), Mason Thames (Miller), Scott Eastwood</p>
                    <p><strong>Duração:</strong> 1h 56m</p>
                    <p><b>Gênero:</b> Drama, Romance</p>
                    <p><b>Enredo:</b>Um acidente devastador revela uma traição chocante. Morgan Grant e sua filha, Clara, exploram o que restou enquanto confrontam segredos de família, redefinem o amor e se redescobrem.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-4.jpg" class="card-img-top" alt="O Bom Garoto">
            <div class="card-body text-center">
                <h5 class="card-title">O Bom Garoto</h5>
                <p><strong>Estreia:</strong> 30 de outubro de 2025 </p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=D0_K9PiamnM" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like3" class="like-checkbox">
                        <label for="like3" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes3">
                    <p><b>Direção:</b> Ben Leonberg</p>
                    <p><strong>Elenco:</strong> Larry Fessenden, Shane Jensen, o cão Indy</p>
                    <p><b>Gênero:</b> Terror, Suspense (Perspectiva Canina)</p>
                    <p><strong>Duração:</strong> 1h 12m</p>
                    <p><b>Enredo:</b>gira em torno do cachorro Indy, que se muda com seu dono, Todd, para uma casa de campo assombrada por forças sobrenaturais. Quando seu tutor começa a ser afetado por essas entidades sombrias, Indy deve usar sua perspectiva única para enfrentar o mal e proteger o humano que ele ama. </p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
                </div>
            </div>
        </div>
    </div>





     <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-5.jpg" class="card-img-top">
            <div class="card-body text-center">
                <h5 class="card-title">O Agente Secreto</h5>
                <p><strong>Estreia:</strong> 6 de novembro de 2025</p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=JB6Wf4DM9GY" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like5" class="like-checkbox">
                        <label for="like5" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes5">
                    <p><b>Direção:</b>  Kleber Mendonça Filho</p>
                    <p><strong>Elenco:</strong> Wagner Moura (Marcelo), Maria Fernanda Cândido, Gabriel Leone, Alice Carvalho, Udo Kier</p>
                    <p><b>Gênero:</b> Thriller Político, Drama, Suspense</p>
                    <p><strong>Duração:</strong> 2h 40m</p>
                    <p><b>Enredo:</b>Em 1977, Marcelo trabalha como professor especializado em tecnologia. Ele decide fugir de seu passado violento e misterioso se mudando de São Paulo para Recife com a intenção de recomeçar sua vida. Marcelo chega na capital pernambucana em plena semana do Carnaval e percebe que atraiu para si todo o caos do qual ele sempre quis fugir. Para piorar a situação, ele começa a ser espionado pelos vizinhos. Inesperadamente, a cidade que ele acreditou que o acolheria ficou longe de ser o seu refúgio</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
                </div>
            </div>
        </div>
    </div> 

    <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-6.jpg" class="card-img-top" alt="Avatar: Fogo e Cinzas">
            <div class="card-body text-center">
                <h5 class="card-title">Predador: Terras Selvagens</h5>
                <p><strong>Estreia:</strong>6 de novembro de 2025</p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=w4HNJqkooZo" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like6" class="like-checkbox">
                        <label for="like6" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes6">
                    <p><b>Direção:</b> Dan Trachtenberg</p>
                     <p><strong>Elenco:</strong> Elle Fanning, Dimitrius Schuster-Koloamatang</p>
                    <p><strong>Duração:</strong> 2h 40m</p>
                    <p><b>Enredo:</b>Predator: Badlands é um futuro filme americano de ação e ficção científica da franquia Predator. É o sétimo filme da série principal e o nono da franquia geral. O filme é dirigido por Dan Trachtenberg, co-escrito por Trachtenberg e Patrick Aison, e estrelado por Elle Fanning e Dimitrius Schuster-Koloamatangi.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-9.jpg" class="card-img-top" alt="Truque de Mestre: O 3º Ato">
            <div class="card-body text-center">
                <h5 class="card-title">Truque de Mestre: O 3º Ato</h5>
                <p><strong>Estreia:</strong>13 de novembro de 2025</p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=_vv523nEIcI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like7" class="like-checkbox">
                        <label for="like7" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes7">
                    <p><b>Direção:</b> Ruben Fleischer</p>
                    <p><strong>Elenco:</strong> Jesse Eisenberg, Woody Harrelson, Dave Franco, Mark Ruffalo, Morgan Freeman, Rosamund Pike</p>
                    <p><b>Gênero:</b> Assalto, Suspense, Mágica</p>
                    <p><strong>Duração:</strong> não foi divulgada até o momento</p>
                    <p><b>Enredo:</b>Os Quatro Cavaleiros e uma nova geração de ilusionistas tentam derrubar uma rede criminosa.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
                </div>
            </div>
        </div>
    </div>

   <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-7.jpg" class="card-img-top" alt="Eddington">
            <div class="card-body text-center">
                <h5 class="card-title">Eddington</h5>
                <p><strong>Estreia:</strong> 18 de novembro de 2025 </p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=oL6jZqExlIk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like8" class="like-checkbox">
                        <label for="like8" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes8">
                    <p><b>Direção:</b> Ari Aster</p>
                    <p><strong>Elenco:</strong> Joaquin Phoenix, Pedro Pascal, Luke Grimes, Emma Stone</p>
                    <p><b>Gênero:</b>Faroeste,Comédia</p>
                    <p><strong>Duração:</strong> 2h 25m</p>
                    <p><b>Enredo:</b>Um impasse entre um xerife e um prefeito de uma pequena cidade gera um conflito entre vizinhos, em maio de 2020, em Eddington, Novo México.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-8.jpg" class="card-img-top" alt="The Running Man (O Sobrevivente)">
            <div class="card-body text-center">
                <h5 class="card-title">O Sobrevivente</h5>
                <p><strong>Estreia:</strong> 20 de novembro de 2025 </p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=mDrsB34BeuI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like9" class="like-checkbox">
                        <label for="like9" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes9">
                    <p><b>Direção:</b> Edgar Wright</p>
                    <p><strong>Elenco:</strong> Glen Powell, Emilia Jones, Josh Brolin, Lee Pace</p>
                    <p><b>Gênero:</b> Ficção Científica, Thriller, Distopia</p>
                    <p><strong>Duração:</strong> 2h 26m</p>
                    <p><b>Enredo:</b>Desesperado por dinheiro para salvar sua filha doente, Ben Richards se junta ao programa de maior audiência na televisão chamado "O Sobrevivente", uma competição mortal onde os concorrentes devem sobreviver por 30 dias enquanto são caçados por assassinos profissionais.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
                </div>
            </div>
        </div>
    </div>


   <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-10.jpg" class="card-img-top" alt="Sorry, Baby">
            <div class="card-body text-center">
                <h5 class="card-title">Sorry, Baby</h5>
                <p><strong>Estreia:</strong> 20 de novembro de 2025 </p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=Rc0jgWoZo9w" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like10" class="like-checkbox">
                        <label for="like10" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes10">
                    <p><b>Direção:</b> Eva Victor</p>
                    <p><strong>Elenco:</strong> Eva Victor, Naomi Ackie, Louis Cancelmi</p>
                    <p><b>Gênero:</b>Drama</p>
                    <p><strong>Duração:</strong>1h 44m</p>
                    <p><b>Enredo:</b>Traduzido do inglês-Sorry, Baby é um filme americano independente de comédia dramática e humor negro de 2025, escrito e dirigido por Eva Victor em sua estreia no cinema. O filme é estrelado por Victor, Naomi Ackie, Louis Cancelmi, Kelly McCormack, Lucas Hedges e John Carroll Lynch.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-11.jpg" class="card-img-top" alt="Wicked: Parte 2">
            <div class="card-body text-center">
                <h5 class="card-title">Wicked: Parte 2</h5>
                <p><strong>Estreia:</strong>  20 de novembro de 2025</p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=p90PAUN793U" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like11" class="like-checkbox">
                        <label for="like11" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes11">
                    <p><b>Direção:</b> Jon M. Chu</p>
                    <p><strong>Elenco:</strong> Cynthia Erivo (Elphaba), Ariana Grande (Glinda), Jonathan Bailey, Michelle Yeoh, Jeff Goldblum</p>
                    <p><b>Gênero:</b> Musical, Fantasia, Comédia Dramática</p>
                    <p><strong>Duração:</strong>2h 18m</p>
                    <p><b>Enredo:</b>Demonizada como a Bruxa Má do Oeste, Elphaba vive no exílio, enquanto Glinda reside na Cidade Esmeralda. Quando uma multidão furiosa se levanta contra a Bruxa Má, ela precisa se unir com Glinda para transformar a si mesma e todo o Oz, para o bem.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-12.jpg" class="card-img-top" alt="Zootopia 2">
            <div class="card-body text-center">
                <h5 class="card-title">Zootopia 2</h5>
                <p><strong>Estreia:</strong>27 de novembro de 2025</p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=_UmBPK3D6X4" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like12" class="like-checkbox">
                        <label for="like12" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes12">
                    <p><b>Direção:</b> Jared Bush, Byron Howard</p>
                    <p><strong>Elenco:</strong> Ginnifer Goodwin (Judy Hopps), Jason Bateman (Nick Wilde), Idris Elba, Ke Huy Quan, Andy Samberg</p>
                    <p><b>Gênero:</b> Animação, Comédia, Família</p>
                    <p><strong>Duração:</strong>1h 50m</p>
                    <p><b>Enredo:</b>Os heróis e policiais novatos Judy Hopps e Nick Wilde estão de volta para mais uma aventura extravagante pela grande metrópole animal de Zootopia. Em Zootopia 2, após desvendarem o maior caso da história da cidade, Judy e Nick são surpreendidos por uma ordem do Chefe Bogo: os dois detetives precisarão frequentar o programa de aconselhamento Parceiros em Crise. A união da dupla é colocada à prova quando surge um mistério ligado a um recém-chegado à cidade: o misterioso e venenoso réptil Gary De’Snake. Para encontrar as soluções para o caso envolvendo a víbora, Judy e Nick devem desvendar novas partes da cidade, sendo testados o tempo todo.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Fechar</button>
                </div>
            </div>
        </div>
    </div>

     <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-13.jpg" class="card-img-top" alt="Five Nights at Freddy's 2">
            <div class="card-body text-center">
                <h5 class="card-title">Five Nights at Freddy's 2</h5>
                <p><strong>Estreia:</strong>4 de dezembro de 2025</p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=w8oP0T-7USo" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like13" class="like-checkbox">
                        <label for="like13" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes13">
                    <p><b>Direção:</b> Emma Tammi</p>
                    <p><strong>Elenco:</strong> Josh Hutcherson, Elizabeth Lail, Piper Rubio, Matthew Lillard, Skeet Ulrich, Wayne Knight</p>
                    <p><b>Gênero:</b> Terror, Sobrenatural</p>
                    <p><strong>Duração:</strong>1h 50m</p>
                    <p><b>Enredo:</b>A irmã de 11 anos de Mike sai escondido para se reencontrar com Freddy, Bonnie, Chica e Foxy. Ela desencadeia uma aterrorizante série de eventos que revelam segredos sombrios sobre a verdadeira origem de Freddy.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-2.jpg" class="card-img-top" alt="Quando o Céu se Engana">
            <div class="card-body text-center">
                <h5 class="card-title">Quando o Céu se Engana</h5>
                <p><strong>Estreia:</strong> 11 de dezembro de 2025 </p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=_wK3okTuk6I" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like14" class="like-checkbox">
                        <label for="like14" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes14">
                    <p><b>Direção:</b> Aziz Ansari</p>
                    <p><strong>Elenco:</strong> Keanu Reeves (Anjo Gabriel), Aziz Ansari, Seth Rogen, Sandra Oh</p>
                    <p><b>Gênero:</b> Comédia, Ação</p>
                    <p><strong>Duração:</strong> 1h 38m</p>
                    <p><b>Enredo:</b>Um anjo bem-intencionado, mas inepto, chamado Gabriel interfere nas vidas de um trabalhador em dificuldades e de um rico capitalista de risco.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
                </div>
            </div>
        </div>
    </div>

   <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-15.jpg" class="card-img-top" alt="Avatar: Fogo e Cinzas">
            <div class="card-body text-center">
                <h5 class="card-title">Avatar: Fogo e Cinzas</h5>
                <p><strong>Estreia:</strong> 18 de Dezembro de 2025</p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=yXPWsdT43YE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like15" class="like-checkbox">
                        <label for="like15" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes15">
                    <p><b>Direção:</b> James Cameron</p>
                    <p><strong>Elenco:</strong> Sam Worthington, Zoe Saldaña, Kate Winslet, Sigourney Weaver, Oona Chaplin, Stephen Lang</p>
                    <p><b>Gênero:</b> Ficção Científica, Aventura, Ação</p>
                    <p><strong>Duração:</strong>3h 12m</p>
                    <p><b>Enredo:</b>O conflito em Pandora aumenta quando Jake e Neytiri encontram uma nova e agressiva tribo Na'vi.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Fechar</button>
                </div>
            </div>
        </div>
    </div>

   <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-14.jpg" class="card-img-top" alt="Anaconda: Novo Jogo">
            <div class="card-body text-center">
                <h5 class="card-title">Anaconda</h5>
                <p><strong>Estreia:</strong> 25 de dezembro de 2025</p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=vqcEnyyC4Ac" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like16" class="like-checkbox">
                        <label for="like16" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes16">
                    <p><b>Direção:</b>Tom Gormican</p>
                    <p><strong>Elenco:</strong> Jack Black, Paul Rudd, Selton Mello</p>
                    <p><b>Gênero:</b> Aventura, Comédia, Terror</p>
                    <p><strong>Duração:</strong>1h 50m<p/>
                    <p><b>Enredo:</b>Um reboot do filme original de 1997 e o sexto filme da franquia de filmes Anaconda em geral</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
                </div>
            </div>
        </div>
    </div>

   <div class="col-md-3">
        <div class="card">
            <img src="filme_2025/2025-16.jpg" class="card-img-top" alt="A Empregada">
            <div class="card-body text-center">
                <h5 class="card-title">A Empregada</h5>
                <p><strong>Estreia:</strong>  1º de janeiro de 2026 </p>
                <div class="d-flex justify-content-center gap-2 mt-2">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Saiba Mais</button>
                    <a href="https://www.youtube.com/watch?v=Nsm0qczuTZk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
                    <div class="like-container">
                        <input type="checkbox" id="like17" class="like-checkbox">
                        <label for="like17" class="like-label">&#10084;</label>
                    </div>
                </div>
                <div class="collapse mt-2" id="detalhes17">
                    <p><b>Direção:</b> Paul Feig</p>
                    <p><strong>Elenco:</strong> Sydney Sweeney (Millie), Amanda Seyfried (Nina Winchester), Brandon Sklenar</p>
                    <p><b>Gênero:</b> Suspense, Thriller Psicológico</p>
                     <p><strong>Duração:</strong>1h 50m<p/>
                    <p><b>Enredo:</b>Em A Empregada, uma jovem começa a trabalhar na casa de um casal muito rico, mas tanto ela quanto os patrões escondem segredos sombrios. O filme de suspense é baseado no romance best-seller da autora Freida McFadden e conta a história de Millie Calloway (Sydney Sweeney) uma jovem com um passado turbulento que busca um recomeço, então se candidata para trabalhar como empregada doméstica. Ela é contratada por Nina (Amanda Seyfried) e Andrew Winchester (Brandon Sklenar), um casal milionário e perigoso, mas o trabalho se mostra muito mais difícil e sofrido do que imaginava. Nina suja todos os cômodos da mansão só para vê-la limpar, manda que ela leve e busque a filha do casal em todos os lugares e conta mentiras sobre a menina e tortura o marido com chantagem psicológica, mas Millie aceita tudo de cabeça baixa por empatia com Andrew e porque acredita que não conseguirá oportunidades melhores por causa de seu histórico problemático. No entanto, com o tempo ela descobre que os segredos da família Winchester conseguem ser bem mais sombrios e perigosos do que os seus.</p>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Fechar</button>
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