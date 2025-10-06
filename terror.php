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

/* === NOVO: Keyframes para o efeito de TREMOR SUTIL === */
@keyframes subtle-shake {
    0%, 100% { transform: translateX(0) rotate(0); }
    10% { transform: translateX(-1px) rotate(-0.5deg); }
    20% { transform: translateX(1px) rotate(0.5deg); }
    30% { transform: translateX(-1.5px) rotate(-0.7deg); }
    40% { transform: translateX(1.5px) rotate(0.7deg); }
    50% { transform: translateX(-1px) rotate(-0.5deg); }
    60% { transform: translateX(1px) rotate(0.5deg); }
    70% { transform: translateX(-1.5px) rotate(-0.7deg); }
    80% { transform: translateX(1.5px) rotate(0.7deg); }
    90% { transform: translateX(-1px) rotate(-0.5deg); }
}

/* Cards arredondados e animados */
.card {
    background-color: #ffffff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    /* APLICAÇÃO DO TREMOR */
    animation: subtle-shake 4s infinite alternate;
}

.card:hover {
    /* O efeito de levitação no hover deve ter prioridade sobre o tremor */
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.2);
    /* Opcional: Para parar o tremor no hover, adicione: animation: none; */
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
        <h1>Filmes de Terror</h1>
        <p>Prepare-se para o pavor! Esta coleção traz os mestres do suspense, do sobrenatural e do horror psicológico que farão você conferir o trinco da porta.</p>
    </div>
  <div class="row g-4" id="accordionTerror">

    <!-- Filme 1 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Terror pôsters/terror1.jpg" class="card-img-top" alt="Onibaba">
        <div class="card-body text-center">
          <h5 class="card-title">Onibaba</h5>
          <p><strong>Ano:</strong> 1964</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=vCPEJ982dxo" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes1">
            <p><strong>Classificação:</strong> 18 anos</p>
            <p><strong>Duração:</strong> 1h 43m</p>
            <p><strong>Onde assistir:</strong> YouTube</p>
            <p><strong>Enredo:</strong> Enquanto seu filho, Kichi, luta na guerra, uma mulher e sua nora sobrevivem matando samurais que se perdem em seu pântano e vendendo todos os objetos de valor que encontram. Ambas ficam arrasados quando descobrem que Kichi morreu, mas a nora logo começa um caso com um vizinho que sobreviveu à guerra, Hachi. A mãe desaprova e, quando não consegue roubar Hachi para si, tenta assustar a nora com uma máscara misteriosa de um samurai morto.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 2 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Terror pôsters/terror2.jpg" class="card-img-top" alt="Terrifier">
        <div class="card-body text-center">
          <h5 class="card-title">Terrifier</h5>
          <p><strong>Ano:</strong> 2016</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=fN5j1MtGO2Q" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like2" class="like-checkbox">
          <label for="like2" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes2">
            <p><strong>Classificação:</strong> 18 anos</p>
            <p><strong>Duração:</strong> 1h 25m</p>
            <p><strong>Onde assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Enquanto cuida de duas crianças no halloween, uma babá encontra uma antiga fita VHS no saco de doces. O filme apresenta três contos de terror, todos ligados entre si por um palhaço assassino. Ao longo da noite, coisas estranhas começam a acontecer na casa e a presença do palhaço parece cada vez mais real.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 3 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Terror pôsters/terror3.jpg" class="card-img-top" alt="Abigail">
        <div class="card-body text-center">
          <h5 class="card-title">Abigail</h5>
          <p><strong>Ano:</strong> 2024</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=4EEDJFCKryE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like3" class="like-checkbox">
          <label for="like3" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes3">
            <p><strong>Classificação:</strong> 18 anos</p>
            <p><strong>Duração:</strong> 1h 49m</p>
            <p><strong>Onde assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Um grupo de criminosos sequestra a filha de 12 anos de uma figura poderosa. Mantendo-a em uma mansão isolada, o plano deles começa a desmoronar quando descobrem que a jovem prisioneira é na verdade uma vampira.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 4 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Terror pôsters/terror4.jpg" class="card-img-top" alt="Annabelle 2: A Criação do Mal">
        <div class="card-body text-center">
          <h5 class="card-title">Annabelle 2: A Criação do Mal</h5>
          <p><strong>Ano:</strong> 2017</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=jAw1nwD_BJo" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like4" class="like-checkbox">
          <label for="like4" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes4">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 49m</p>
            <p><strong>Onde assistir:</strong> HBO Max</p>
            <p><strong>Enredo:</strong> Anos após a trágica morte de sua filha, um habilidoso artesão de bonecas e sua esposa decidem, por caridade, acolher em sua casa uma freira e dezenas de meninas desalojadas de um orfanato. Atormentado pelas lembranças traumáticas, o casal ainda precisa lidar com um amendrontador demônio do passado: Annabelle, criação do artesão.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 5 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Terror pôsters/terror5.jpg" class="card-img-top" alt="Oddity - Objetos Obscuros">
        <div class="card-body text-center">
          <h5 class="card-title">Oddity - Objetos Obscuros</h5>
          <p><strong>Ano:</strong> 2024</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=Ttzb2uIDkmE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like5" class="like-checkbox">
          <label for="like5" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes5">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 1h 38m</p>
            <p><strong>Onde assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Após o brutal assassinato de sua irmã gêmea, Darcy busca vingança aproveitando o poder de artefatos assombrados contra os responsáveis.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 6 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Terror pôsters/terror6.jpg" class="card-img-top" alt="Fale Comigo">
        <div class="card-body text-center">
          <h5 class="card-title">Fale Comigo</h5>
          <p><strong>Ano:</strong> 2022</p>
         <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=zIt5jSNPxNI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like6" class="like-checkbox">
          <label for="like6" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes6">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 1h 35m</p>
            <p><strong>Onde assistir:</strong> Hbo Max</p>
            <p><strong>Enredo:</strong> Um grupo de amigos descobre uma mão embalsamada que lhes permite conjurar espíritos. Viciados na emoção, eles se divertem filmando suas interações com o mundo espiritual. Até que Mia, uma jovem que perdeu a mãe, vai longe demais e abre uma porta permanente para o mundo espiritual. Sem saída, ela começa a ser assombrada por aparições malignas.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 7 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Terror pôsters/terror7.jpg" class="card-img-top" alt="Ring - O Chamado">
        <div class="card-body text-center">
          <h5 class="card-title">Ring - O Chamado</h5>
          <p><strong>Ano:</strong> 1998 </p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=WcgCM2FyU8s" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like7" class="like-checkbox">
          <label for="like7" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes7">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 1h 36m</p>
            <p><strong>Onde assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Um vídeo com imagens apavorantes, que leva a um telefonema prevendo a morte de quem o assiste. Uma repórter não acredita até assistir ao vídeo. Agora ela precisa desvendar o mistério antes que o seu tempo acabe.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 8 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Terror pôsters/terror8.jpg" class="card-img-top" alt="A Invocação do Mal">
        <div class="card-body text-center">
          <h5 class="card-title">A Invocação do Mal</h5>
          <p><strong>Ano:</strong> 2013</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=22ZZN5-Uvzw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like8" class="like-checkbox">
          <label for="like8" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes8">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 52m</p>
            <p><strong>Onde assistir:</strong> HBO Max</p>
            <p><strong>Enredo:</strong> Os investigadores paranormais Ed e Lorraine Warren trabalham para ajudar a família aterrorizada por uma entidade demoníaca em sua fazenda.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 9 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Terror pôsters/terror9.jpg" class="card-img-top" alt="Deixe Ela Entrar">
        <div class="card-body text-center">
          <h5 class="card-title">Deixe Ela Entrar</h5>
          <p><strong>Ano:</strong> 2008</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=sPjLPIQ6RDk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like9" class="like-checkbox">
          <label for="like9" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes9">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 1h 54m</p>
            <p><strong>Onde assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Oskar é um menino sueco de 12 anos, que sofre bullying na escola. Quando se apaixona pela vizinha Eli, ele ganha forças para lutar, mas descobre que a menina tem um segredo.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 10 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Terror pôsters/terror10.jpg" class="card-img-top" alt="Um Lugar Silencioso">
        <div class="card-body text-center">
          <h5 class="card-title">Um Lugar Silencioso</h5>
          <p><strong>Ano:</strong> 2018</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=8W6iMmhVDgE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like10" class="like-checkbox">
          <label for="like10" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes10">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 30m</p>
            <p><strong>Onde assistir:</strong> Paramout +</p>
            <p><strong>Enredo:</strong>Em uma fazenda nos Estados Unidos, uma família do meio-oeste é perseguida por uma entidade fantasmagórica assustadora. Para se protegerem, devem permanecer em silêncio absoluto, a qualquer custo, pois o perigo é ativado pela percepção do som.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 11 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Terror pôsters/terror11.jpg" class="card-img-top" alt="O Iluminado">
        <div class="card-body text-center">
          <h5 class="card-title">O Iluminado</h5>
          <p><strong>Ano:</strong> 1980</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=dSQ3yN5yJ0g" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like11" class="like-checkbox">
          <label for="like11" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes11">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 2h 26m</p>
            <p><strong>Onde assistir:</strong> HBO Max</p>
            <p><strong>Enredo:</strong> Jack Torrance se torna caseiro de inverno do isolado Hotel Overlook, nas montanhas do Colorado, na esperança de curar seu bloqueio de escritor. Ele se instala com a esposa Wendy e o filho Danny, que é atormentando por premonições. Jack não consegue escrever e as visões de Danny se tornam mais perturbadoras. O escritor descobre os segredos sombrios do hotel e começa a se transformar em um maníaco homicida, aterrorizando sua família.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 12 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Terror pôsters/terror12.jpg" class="card-img-top" alt="Halloween">
        <div class="card-body text-center">
          <h5 class="card-title">Halloween</h5>
          <p><strong>Ano:</strong> 1978</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=T5ke9IPTIJQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like12" class="like-checkbox">
          <label for="like12" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes12">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 1h 31m</p>
            <p><strong>Onde assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Em 1963, durante uma noite fria de Halloween, o pequeno Michael Myers, de seis anos, assassina brutalmente sua irmã adolescente, Judith. Ele é condenado e fica detido por 15 anos em uma instituição sob vigilância constante do Dr. Sam Loomis. Em 1978, na véspera de Halloween, Michael rouba um carro e escapa do sanatório Smith's Grove. Ele retorna à sua pacata cidade natal de Haddonfield, Illinois, onde procura suas próximas vítimas.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Fechar</button>
          </div>
        </div>
      </div>
    </div>

   <!-- Filme 13 -->
<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Terror pôsters/Terror14.jpg" class="card-img-top" alt="Five Nights">
    <div class="card-body text-center">
      <h5 class="card-title">five nights at freddy's o medo sem fim</h5>
      <p><strong>Ano:</strong> 2023</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=h2lVX71L_3A" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like14" class="like-checkbox">
          <label for="like14" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes13">
        <p><strong>Classificação:</strong> 14 anos</p>
        <p><strong>Duração:</strong> 1h 54m</p>
        <p><strong>Onde assistir:</strong> Netflix</p>
        <p><strong>Enredo:</strong>No Freddy Fazbear's Pizza, robôs animados fazem a festa das crianças durante o dia. Quando chega a noite, eles se transformam em assassinos psicopatas.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 14 -->
<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Terror pôsters/Terror15.jpg" class="card-img-top" alt="Urso em Po Branco">
    <div class="card-body text-center">
      <h5 class="card-title">O Urso do Pó Branco</h5>
      <p><strong>Ano:</strong> 2023</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=A0uAoXdq9Ko" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like15" class="like-checkbox">
          <label for="like15" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes14">
        <p><strong>Classificação:</strong> 16 anos</p>
        <p><strong>Duração:</strong> 1h 31m</p>
        <p><strong>Onde assistir:</strong> Netflix</p>
        <p><strong>Enredo:</strong> Depois de uma operação de contrabando de drogas fracassada, um urso negro ingere uma grande quantidade de cocaína e começa um tumulto movido a drogas.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 15 -->
<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Terror pôsters/Terror16.jpg" class="card-img-top" alt="Palhaços Assassinos do Espaço Sideral">
    <div class="card-body text-center">
      <h5 class="card-title">palhaços assassinos do espaço sideral</h5>
      <p><strong>Ano:</strong> 1988</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=ETiSMS4i1as" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like16" class="like-checkbox">
          <label for="like16" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes15">
        <p><strong>Classificação:</strong> 14 anos</p>
        <p><strong>Duração:</strong> 1h 28m</p>
        <p><strong>Onde assistir:</strong> Amazon Prime</p>
        <p><strong>Enredo:</strong> Um grupo de palhaços alienígenas chegam para raptar pessoas de cidades pequenas, envolvendo suas presas em algodão doce para comê-las depois.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Filme 16 -->
<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Terror pôsters/Terror17.jpg" class="card-img-top" alt="Midsommar">
    <div class="card-body text-center">
      <h5 class="card-title">Midsommar - O Mal Não Espera a Noite</h5>
      <p><strong>Ano:</strong> 2019</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=T-fo5q3o0XI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like17" class="like-checkbox">
          <label for="like17" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes16">
        <p><strong>Classificação:</strong> 18 anos</p>
        <p><strong>Duração:</strong> 2h 51m</p>
        <p><strong>Onde assistir:</strong> HBO Max</p>
        <p><strong>Enredo:</strong>Após vivenciar uma tragédia pessoal, Dani vai com o namorado Christian e um grupo de amigos até a Suécia para participar de um festival local de verão. Mas, ao invés das férias tranquilas com a qual todos sonhavam, o grupo se depara com rituais bizarros de uma adoração pagã.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Terror pôsters/Terror18.jpg" class="card-img-top" alt="Midsommar">
    <div class="card-body text-center">
      <h5 class="card-title">O Exorcista</h5>
      <p><strong>Ano:</strong> 1973 </p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=4x6a6igB1AQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like18" class="like-checkbox">
          <label for="like18" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes18">
        <p><strong>Classificação:</strong> 14 anos</p>
        <p><strong>Duração:</strong> 2h 02m</p>
        <p><strong>Onde assistir:</strong> Apple Tv </p>
        <p><strong>Enredo:</strong>Atriz vai gradativamente tomando consciência de que a sua filha de 12 anos está tendo um comportamento completamente assustador. Ela decide pedir ajuda a um padre, que também é um psiquiatra, e ele chega à conclusão de que a garota está possuída pelo demônio. Ele solicita a ajuda de um segundo sacerdote, especialista em exorcismo, para tentar livrar a menina desta terrível possessão.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Terror pôsters/Terror19.jpg" class="card-img-top" alt="Midsommar">
    <div class="card-body text-center">
      <h5 class="card-title">Carrie, a Estranha</h5>
      <p><strong>Ano:</strong> 1976</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=j9Mg-GRS46Y" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like19" class="like-checkbox">
          <label for="like19" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes19">
        <p><strong>Classificação:</strong> 16 anos</p>
        <p><strong>Duração:</strong> 1h 38m</p>
        <p><strong>Onde assistir:</strong> TeleCine </p>
        <p><strong>Enredo:</strong>A quieta e sensível adolescente Carrie White enfrenta insultos dos colegas na escola e abuso em casa de sua mãe, uma fanática religiosa. Quando estranhos acontecimentos começam a acontecer em torno de Carrie, ela começa a suspeitar que tem poderes sobrenaturais. Convidada para o baile da escola pelo autoritário Tommy Ross, Carrie tenta relaxar, mas as coisas tomam um rumo sombrio e violento.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Terror pôsters/Terror20.jpg" class="card-img-top" alt="Midsommar">
    <div class="card-body text-center">
      <h5 class="card-title">O Massacre da Serra Elétrica</h5>
      <p><strong>Ano:</strong> 1974 </p>
     <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=hMI41c3STXw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like20" class="like-checkbox">
          <label for="like20" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes20">
        <p><strong>Classificação:</strong> 16 anos</p>
        <p><strong>Duração:</strong> 1h 23m</p>
        <p><strong>Onde assistir:</strong> Prime Video </p>
        <p><strong>Enredo:</strong>A jovem Sally fica sabendo que o túmulo de seu avô pode ter sido vandalizado e decide cair na estrada com o irmão e um grupo de amigos para visitar o local e investigar. Depois de um desvio para a antiga casa de fazenda de seus parentes, os jovens descobrem uma família de canibais morando na assustadora residência ao lado. O mais insano membro do clã é Leatherface, que usa uma máscara confeccionada com pele humana e estraçalha suas vítimas usando uma serra elétrica.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Terror pôsters/Terror21.jpg" class="card-img-top" alt="Midsommar">
    <div class="card-body text-center">
      <h5 class="card-title">It: A Coisa</h5>
      <p><strong>Ano:</strong> 2017</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes21">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=dD264ZjfKlk" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like21" class="like-checkbox">
          <label for="like21" class="like-label">&#10084;</label>
          </div>
          </div>
      <div class="collapse mt-2" id="detalhes21">
        <p><strong>Classificação:</strong> 16 anos</p>
        <p><strong>Duração:</strong> 2h 15m</p>
        <p><strong>Onde assistir:</strong> HBO Max</p>
        <p><strong>Enredo:</strong>Um grupo de crianças se une para investigar o misterioso desaparecimento de vários jovens em sua cidade. Eles descobrem que o culpado é Pennywise, um palhaço cruel que se alimenta de seus medos e cuja violência teve origem há vários séculos.</p>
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