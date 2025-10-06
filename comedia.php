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
.category-header-card {
    background-color: #ffffff;
    border-radius: 15px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    padding: 40px 20px; /* Espaçamento interno */
    margin-bottom: 40px; /* Espaço entre o card e os filmes */
    text-align: center;
}

/* Estilo do Título (Adaptado do H2 anterior, agora um H1 dentro do card) */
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

/* REMOVIDO: O estilo do H2 original, pois ele foi substituído pelo .category-header-card h1 */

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
        <h1>Filmes de Comédia</h1>
        <p>Precisando de uma dose de risadas? Dos clássicos hilários à sátiras modernas, confira a nossa seleção e garanta bom humor, do início ao fim.</p>
    </div>
    
    <div class="row g-4">

    <div class="col-md-3 mb-3">
  <div class="card">
    <img src="Comédia posters/comedia1.jpg" class="card-img-top" alt="A Ressaca">
    <div class="card-body text-center">
      <h5 class="card-title">A Ressaca</h5>
      <p><strong>Ano:</strong> 2010</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
      <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
       <a href="https://www.youtube.com/watch?v=8L1_bfe6yXk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
        </div>
       </div>
      <div class="collapse mt-2" id="detalhes1">
        <p><strong>Classificação:</strong> 16 anos</p>
         <p><strong>Duração:</strong> 1h 41m</p>
        <p><strong>Onde Assistir:</strong> Prime Video</p>
        <p><strong>Enredo:</strong> Após viverem um tempo separados, quatro amigos juntam-se quando um deles quer se suicidar. Nenhum deles está feliz com suas vidas, então decidem ir para um resort de esqui, onde têm a oportunidade de curtirem um tempo juntos. Depois de uma noite bebendo dentro de uma banheira, eles acordam em 1986 e têm a chance de reescrever o passado.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
      </div>
    </div>
  </div>
</div>


    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia2.jpg" class="card-img-top" alt="Improvisação Perigosa">
        <div class="card-body text-center">
          <h5 class="card-title">Improvisação Perigosa</h5>
          <p><strong>Ano:</strong> 2025</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=xFTJTFTw56w" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like2" class="like-checkbox">
          <label for="like2" class="like-label">&#10084;</label>
        </div>
          </div>
          <div class="collapse mt-2" id="detalhes2">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 1h 49m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Kat, uma professora de improvisação, começa a questionar se perdeu sua chance de sucesso. Um policial disfarçado oferece a ela um papel decisivo e ela recruta dois de seus alunos para se infiltrarem nas gangues de Londres, disfarçados de criminosos perigosos.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia3.jpg" class="card-img-top" alt="Meu Novo Brinquedo">
        <div class="card-body text-center">
          <h5 class="card-title">Meu Novo Brinquedo</h5>
          <p><strong>Ano:</strong> 2022</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=XmsNQIxF-kA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like3" class="like-checkbox">
          <label for="like3" class="like-label">&#10084;</label>
        </div>
          </div>
          <div class="collapse mt-2" id="detalhes3">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 52m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Para suprir as necessidades de sua família, Samy consegue um emprego como vigia noturno em uma loja. Philippe é o homem mais rico da França e para o aniversário de Alexandre, seu único filho e herdeiro de sua fortuna, ele abre o departamento de brinquedos da loja onde Samy trabalha e diz a criança que ele pode levar o que quiser, até mesmo o vigia.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia4.jpg" class="card-img-top" alt="Pato!">
        <div class="card-body text-center">
          <h5 class="card-title">Pato!</h5>
          <p><strong>Ano:</strong> 2023</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=-hWlIC1gvPE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like4" class="like-checkbox">
         <label for="like4" class="like-label">&#10084;</label>
         </div>
          </div>
          <div class="collapse mt-2" id="detalhes4">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 22m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Família de patos decide deixar a segurança de um lago da Nova Inglaterra, nos Estados Unidos, para se aventurar na Jamaica. No entanto, seus planos são frustrados quando eles se perdem e acabam na cidade de Nova York.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia5.jpg" class="card-img-top" alt="Como se Tornar um Homem Moderno">
        <div class="card-body text-center">
          <h5 class="card-title">Como se Tornar um Homem Moderno</h5>
          <p><strong>Ano:</strong> 2023</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=oUd05r3ebV8" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
           <input type="checkbox" id="like5" class="like-checkbox">
           <label for="like5" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes5">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 1h 39m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Andrés é um homem conservador que trabalha na Receita Federal. Ele se sente superior aos demais, mas pós discutir com uma colega ele acaba sendo transferido para o Ministério da Igualdade, onde será obrigado a se adaptar aos novos tempos.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia6.jpg" class="card-img-top" alt="Os Fantasmas Se Divertem">
        <div class="card-body text-center">
          <h5 class="card-title">Os Fantasmas Se Divertem</h5>
          <p><strong>Ano:</strong> 1988</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=ickbVzajrk0" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like6" class="like-checkbox">
           <label for="like6" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes6">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 1h 32m</p>
            <p><strong>Onde Assistir:</strong> Hbo Max</p>
            <p><strong>Enredo:</strong> Depois de morrerem em um acidente de carro, Bárbara e Adam Maitland se encontram presos, assombrando sua antiga casa. Quando uma nova família e sua filha adolescente, Lydia, mudam para a residência, o casal de fantasmas tenta, sem sucesso, assustar os novos moradores. Suas tentativas de assombração atraem um espírito espalhafatoso, cuja ajuda se torna perigosa tanto para o par de almas, quanto para a inocente Lydia</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia7.jpg" class="card-img-top" alt="O Circo">
        <div class="card-body text-center">
          <h5 class="card-title">O Circo</h5>
          <p><strong>Ano:</strong> 1928</p>
           <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=V0mfJ0RXvV0" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like7" class="like-checkbox">
           <label for="like7" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes7">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 10m</p>
            <p><strong>Onde Assistir:</strong> TeleCine</p>
            <p><strong>Enredo:</strong> Um batedor de carteiras está agindo em meio a multidão. Para evitar que seja pego, ele coloca uma carteira roubada no bolso de um vagabundo, sem que ele perceba. Quando a polícia se afasta, o batedor volta para recuperar o dinheiro perdido. O vagabundo foge do batedor e da polícia, entrando, sem querer, no picadeiro de um circo. Como suas trapalhadas fazem sucesso junto ao público, o dono do circo resolve contratá-lo e fazer dele sua atração principal.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia8.jpg" class="card-img-top" alt="Kung Fu Panda">
        <div class="card-body text-center">
          <h5 class="card-title">Kung Fu Panda</h5>
          <p><strong>Ano:</strong> 2008</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=PXi3Mv6KMzY" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like8" class="like-checkbox">
           <label for="like8" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes8">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 32m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong>Po é um panda que trabalha na loja de macarrão da sua família e sonha em transformar-se em um mestre de kung fu. Seu sonho se torna realidade quando, inesperadamente, ele deve cumprir uma profecia antiga e estudar a arte marcial com seus ídolos, os Cinco Furiosos. Po precisa de toda a sabedoria, força e habilidade que conseguir reunir para proteger seu povo de um leopardo da neve malvado.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia9.jpg" class="card-img-top" alt="S.O.S.">
        <div class="card-body text-center">
          <h5 class="card-title">S.O.S. - Tem um Louco Solto no Espaço</h5>
          <p><strong>Ano:</strong> 1987</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=hhF1Nf8Rs2k" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like9" class="like-checkbox">
           <label for="like9" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes9">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 36m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong>Depois que o planeta Spaceball virou um deserto, o maquiavélico presidente Skroob resolve tomar o ar de Druidia, o planeta vizinho, e manda o vilão Lord Dark Helmet sequestrar a princesa Vespa e exigir de seu pai, o rei, que libere todo o ar.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia10.jpg" class="card-img-top" alt="Beetlejuice Beetlejuice">
        <div class="card-body text-center">
          <h5 class="card-title">Beetlejuice Beetlejuice</h5>
          <p><strong>Ano:</strong> 2024</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=0LwUksasjrQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like10" class="like-checkbox">
           <label for="like10" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes10">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 45m</p>
            <p><strong>Onde Assistir:</strong> Hbo Max</p>
            <p><strong>Enredo:</strong>Lydia Deetz já é adulta e mãe da adolescente Astrid, que repentinamente descobre a misteriosa maquete da cidade no sótão e abre, sem querer, o portal para a vida após a morte, mais uma vez virando a vida da família Deetz de ponta-cabeça.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia11.jpg" class="card-img-top" alt="Gente Grande">
        <div class="card-body text-center">
          <h5 class="card-title">Gente Grande</h5>
          <p><strong>Ano:</strong> 2010</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=pHQw09ppJZ4" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like11" class="like-checkbox">
           <label for="like11" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes11">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 1h 42m</p>
            <p><strong>Onde Assistir:</strong> Hbo Max</p>
            <p><strong>Enredo:</strong>A morte do treinador de basquete de infância de velhos amigos reúne a turma no mesmo lugar que celebraram um campeonato anos atrás. Os amigos, acompanhados de suas esposas e filhos, descobrem que idade não significa o mesmo que maturidade.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia12.jpg" class="card-img-top" alt="As Branquelas">
        <div class="card-body text-center">
          <h5 class="card-title">As Branquelas</h5>
          <p><strong>Ano:</strong> 2004</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=seoJIPLLWp0" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like12" class="like-checkbox">
           <label for="like12" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes12">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 49m</p>
            <p><strong>Onde Assistir:</strong> Hbo Max</p>
            <p><strong>Enredo:</strong> Dois irmãos agentes do FBI, Marcus e Kevin Copeland, acidentalmente evitam que bandidos sejam presos em uma apreensão de drogas. Como castigo, eles são forçados a escoltar um par de socialites nos Hamptons. Quando as meninas descobrem o plano da agência, elas se recusam a ir. Sem opções, Marcus e Kevin, dois homens negros, decidem fingir que são as irmãs e se transformam em um par de loiras.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia13.jpg" class="card-img-top" alt="Um Príncipe em Nova York">
        <div class="card-body text-center">
          <h5 class="card-title">Um Príncipe em Nova York</h5>
          <p><strong>Ano:</strong> 1988</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=HiKQ26SJ99A" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like13" class="like-checkbox">
           <label for="like13" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes13">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 56m</p>
            <p><strong>Onde Assistir:</strong> TeleCine</p>
            <p><strong>Enredo:</strong> Akeem é o príncipe de um rico país africano e não deseja mais nada, exceto uma mulher para amá-lo apesar de seu título nobre. Para escapar de um casamento arranjado, Akeem foge para os Estados Unidos acompanhado de seu exigente companheiro, Semmi, para encontrar a sua rainha. Disfarçado como um estudante estrangeiro e trabalhando em um restaurante de comida rápida, ele namora Lisa e luta para não revelar sua verdadeira identidade.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia14.jpg" class="card-img-top" alt="Free Guy">
        <div class="card-body text-center">
          <h5 class="card-title">Free Guy: Assumindo o Controle</h5>
          <p><strong>Ano:</strong> 2021</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=yL65RwsVjA8" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like14" class="like-checkbox">
           <label for="like14" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes14">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 1h 55m</p>
            <p><strong>Onde Assistir:</strong> Disney+</p>
            <p><strong>Enredo:</strong>Um caixa de banco preso a uma entediante rotina tem sua vida virada de cabeça para baixo quando descobre que é um personagem em um jogo interativo. Ele precisa aceitar sua realidade e lidar com o fato de que é o único que pode salvar o mundo.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia15.jpg" class="card-img-top" alt="Irmãos Gêmeos">
        <div class="card-body text-center">
          <h5 class="card-title">Irmãos Gêmeos</h5>
          <p><strong>Ano:</strong> 1988</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=qtlB7q96NMs" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like15" class="like-checkbox">
           <label for="like15" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes15">
            <p><strong>Classificação:</strong> Livre</p>
            <p><strong>Duração:</strong> 1h 47m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Resultados de uma experiência genética, os gêmeos fraternos Julius e Vincent são separados ao nascer. Mary Ann, a mãe, acha que eles estão mortos. Agora, Vincent é um vendedor de rua sem escrúpulos em Los Angeles. Julius, criado por um cientista, cresce humilde, inteligente e forte, mas muito ingênuo sobre o mundo. Quando Julius fica sabendo sobre sua mãe e irmão, ele vai para Los Angeles para encontrar sua família.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia16.jpg" class="card-img-top" alt="Corra que a Polícia Vem Aí!">
        <div class="card-body text-center">
          <h5 class="card-title">Corra que a Polícia Vem Aí!</h5>
          <p><strong>Ano:</strong> 2025</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=Z5h13hNL-LU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like16" class="like-checkbox">
           <label for="like16" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes16">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 25m</p>
            <p><strong>Onde Assistir:</strong> Paramount+</p>
            <p><strong>Enredo:</strong> Seguindo os passos de seu pai atrapalhado, o detetive Frank Drebin Jr. deve resolver um caso de assassinato para evitar que o departamento de polícia seja fechado.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia17.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Central de Inteligência</h5>
          <p><strong>Ano:</strong> 2016</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=Q_Zfna_MSBs" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like17" class="like-checkbox">
           <label for="like17" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes17">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 56m</p>
            <p><strong>Onde Assistir:</strong> Prime Video </p>
            <p><strong>Enredo:</strong>Antes de se tornar um agente da CIA, Bob sofria bullying na época do colégio. Na agência, ele precisa resolver um caso ultrassecreto e recorre a um antigo colega, popular nos tempos da escola, hoje contador.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia18.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Esqueceram de Mim</h5>
          <p><strong>Ano:</strong> 1990 </p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=jEDaVHmw7r4" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like18" class="like-checkbox">
           <label for="like18" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes18">
            <p><strong>Classificação:</strong> Livre </p>
            <p><strong>Duração:</strong> 1h 43m</p>
            <p><strong>Onde Assistir:</strong> Prime Video </p>
            <p><strong>Enredo:</strong> Kevin, de apenas oito anos, é um garoto encrenqueiro que foi acidentalmente esquecido sozinho em casa pela família durante as férias de Natal. Agora, o menino precisa usar a criatividade e proteger sua casa de um par de ladrões atrapalhados.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia19.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Belas e Recatadas (Polite Society)</h5>
          <p><strong>Ano:</strong> 2023</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=1-QYhvJyr6k" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like19" class="like-checkbox">
           <label for="like19" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes19">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 1h 43m</p>
            <p><strong>Onde Assistir:</strong> Prime Video </p>
            <p><strong>Enredo:</strong>Ria tem certeza de que sua irmã está prestes a entrar em um casamento arranjado com uma família do mal. Desesperada para salvá-la, a aspirante a dublê treinada em artes marciais planeja um golpe elaborado para raptar sua irmã durante a cerimônia.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Comédia posters/comedia20.jpg">
        <div class="card-body text-center">
          <h5 class="card-title">Jumanji: Bem-vindo à Selva</h5>
          <p><strong>Ano:</strong> 2017</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=tnpV3q8Q3gg" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
           <input type="checkbox" id="like20" class="like-checkbox">
           <label for="like20" class="like-label">&#10084;</label>
           </div>
          </div>
          <div class="collapse mt-2" id="detalhes20">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 1h 59m</p>
            <p><strong>Onde Assistir:</strong> Prime Video </p>
            <p><strong>Enredo:</strong>Quatro adolescentes encontram um videogame cuja ação se passa em uma floresta tropical. Empolgados com o jogo, eles escolhem seus avatares para o desafio, mas um evento inesperado faz com que eles sejam transportados para dentro do universo fictício, transformando-os nos personagens da aventura.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Fechar</button>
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