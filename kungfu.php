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
        <h1>Filmes de Kung Fu</h1>
        <p>A honra, a disciplina e a técnica se encontram! Uma coleção de clássicos e sucessos, contemporâneos, que celebram a arte marcial chinesa em sua forma mais pura e eletrizante.</p>
    </div>
  <div class="row g-4" id="accordionKungfu">

    <!-- Filme 1 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Kung Fu pôsters/kung fu1.jpg" class="card-img-top" alt="Kung Fu Rookie">
        <div class="card-body text-center">
          <h5 class="card-title">Kung Fu Rookie</h5>
          <p><strong>Ano:</strong> 2023</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=JekmmtfDLFw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes1">
            <p><strong>Classificação:</strong> 14 anos</p>
             <p><strong>Duração:</strong> 1h 19m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Um jovem da aldeia persegue seu sonho de se tornar policial na cidade, enfrentando desafios acadêmicos e criminosos perigosos enquanto protege seu novo amor.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 2 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Kung Fu pôsters/kung fu2.jpg" class="card-img-top" alt="Era uma vez na China">
        <div class="card-body text-center">
          <h5 class="card-title">Era uma vez na China</h5>
          <p><strong>Ano:</strong> 1991</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=thBkMGpeWaU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like2" class="like-checkbox">
          <label for="like2" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes2">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 2h 14m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Cantão, 1875. Forças estrangeiras ameaçam a soberania da China e exploram as pessoas pelo comércio de ópio e trabalho escravo. A lenda das artes marciais Wong Fei Hung é instruído pelo líder local a defender a região.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 3 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Kung Fu pôsters/kung fu3.jpg" class="card-img-top" alt="police story - a guerra das drogas">
        <div class="card-body text-center">
          <h5 class="card-title">police story - a guerra das drogas</h5>
          <p><strong>Ano:</strong> 1985</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=EpXMJ3wo0kI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like3" class="like-checkbox">
          <label for="like3" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes3">
            <p><strong>Classificação:</strong> Livre </p>
            <p><strong>Duração:</strong> 1h 39m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> UKa Kui é um reconhecido policial que consegue prender o chefe do crime de Hong Kong. Depois de ter feito isso, ele precisa proteger a secretária do mafioso, que pretende revelar os crimes cometidos por ele.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 4 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Kung Fu pôsters/kung fu4.jpg" class="card-img-top" alt="IP Man">
        <div class="card-body text-center">
          <h5 class="card-title">IP Man</h5>
          <p><strong>Ano:</strong> 2008</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=RBYbqO_FUA4" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like4" class="like-checkbox">
          <label for="like4" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes4">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 46m</p>
            <p><strong>Onde Assistir:</strong> Prime Video </p>
            <p><strong>Enredo:</strong> Yip Man, um grande mestre da arte marcial Wing Chun, vive em Foshan, na província de Guangdong, no sul da China. Foshan é um famoso centro de aprendizagem para várias disciplinas marciais, mas Man é o mais respeitado dos professores da cidade. Sua vida é complicada pela desaprovação de sua esposa, bem como a presença em Foshan de Jin Shan Zhao, um mestre do norte, que está determinado a desafiar a supremacia de Man.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
          </div>
        </div>
      </div>
    </div>

   <!-- Filme 5: O Voo do Dragão -->
<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Kung Fu pôsters/kung fu50.jpg" class="card-img-top" alt="O Voo do Dragão">
    <div class="card-body text-center">
      <h5 class="card-title">O Voo do Dragão</h5>
      <p><strong>Ano:</strong> 1972</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes50">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=72giNDkKhSE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like50" class="like-checkbox">
          <label for="like5" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes50">
        <p><strong>Classificação:</strong> 14 anos</p>
        <p><strong>Duração:</strong> 1h 40m</p>
        <p><strong>Onde Assistir:</strong> Amazon Prime Video</p>
        <p><strong>Enredo:</strong> Bruce Lee retorna a Roma para enfrentar a máfia local e resgatar amigos em perigo. Entre lutas intensas e cenas memoráveis de artes marciais, ele prova por que é o mestre do kung fu.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
      </div>
    </div>
  </div>
</div>


    <!-- Filme 6 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Kung Fu pôsters/kung fu6.jpg" class="card-img-top" alt="O Tigre e o Dragão">
        <div class="card-body text-center">
          <h5 class="card-title">O Tigre e o Dragão</h5>
          <p><strong>Ano:</strong> 2000</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=qO5sTFI8fxY" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like6" class="like-checkbox">
          <label for="like6" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes6">
            <p><strong>Classificação:</strong> 12 anos</p>
            <p><strong>Duração:</strong> 2h 00m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Na dinastia chinesa Qing do século 19, um guerreiro entrega sua espada à amante para que a leve a um lugar seguro, mas a arma é roubada, e assim começa uma grande perseguição para encontrá-la.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 7 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Kung Fu pôsters/kung fu7.jpg" class="card-img-top" alt="A Noite nos Persegue">
        <div class="card-body text-center">
          <h5 class="card-title">A Noite nos Persegue</h5>
          <p><strong>Ano:</strong> 2018</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=8Ck6A1AWLlI" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like7" class="like-checkbox">
          <label for="like7" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes7">
            <p><strong>Classificação:</strong> 18 anos</p>
            <p><strong>Duração:</strong> 2h 01m</p>
            <p><strong>Onde Assistir:</strong> Netflix </p>
            <p><strong>Enredo:</strong> Um assassino de elite poupa a vida de uma garota durante um massacre, mas acaba se tornando o alvo do ataque de uma gangue violenta.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
          </div>
        </div>
      </div>
    </div>

<!-- Filme 8 -->
<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Kung Fu pôsters/kung fu8.jpg" class="card-img-top" alt="A Fúria do Dragão">
    <div class="card-body text-center">
      <h5 class="card-title">A Fúria do Dragão</h5>
      <p><strong>Ano:</strong> 1972</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=kEtmFPZQiLU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like8" class="like-checkbox">
          <label for="like8" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes8">
        <p><strong>Classificação:</strong> 14 anos</p>
        <p><strong>Duração:</strong> 1h 47m</p>
        <p><strong>Onde Assistir:</strong> Plex</p>
        <p><strong>Enredo:</strong> Chen Chen retorna à sua escola em Xangai quando descobre que seu amado professor foi assassinado. Enquanto investiga sua morte, descobre que uma escola japonesa rival tem uma operação de tráfico de drogas. Para se vingar, ele acaba com os assassinos.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
      </div>
    </div>
  </div>
</div>


    <!-- Filme 9 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Kung Fu pôsters/kung fu9.jpg" class="card-img-top" alt="Operação Dragão">
        <div class="card-body text-center">
          <h5 class="card-title">Operação Dragão</h5>
          <p><strong>Ano:</strong> 1973</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=RCOqXnzN5Ik" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like9" class="like-checkbox">
          <label for="like9" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes9">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 42m</p>
            <p><strong>Onde Assistir:</strong> Apple Tv</p>
            <p><strong>Enredo:</strong> O chefão chinês Han realiza um torneio de artes marciais em sua ilha-fortaleza, mas o evento serve apenas de desculpa para o recrutamento de novos distribuidores de ópio.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 10 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Kung Fu pôsters/kung fu10.jpg" class="card-img-top" alt="Lutar ou Morrer">
        <div class="card-body text-center">
          <h5 class="card-title">Lutar ou Morrer</h5>
          <p><strong>Ano:</strong> 1994</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=0u4r7UVo-7g" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like10" class="like-checkbox">
          <label for="like10" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes10">
            <p><strong>Classificação:</strong> 16 anos</p>
            <p><strong>Duração:</strong> 1h 43m</p>
            <p><strong>Onde Assistir:</strong> Plex</p>
            <p><strong>Enredo:</strong> Chen Zen, um dos alunos da mais importante academia de artes marciais de Xangai, retorna a ela para descobrir que foi arrasada pelos japoneses, que invadiram a China. O fundador da academia, Mestre Huo, também foi aniquilado pelos japoneses, que viram nele um obstáculo para impor seu poder. Chen Zen decidirá investigar o que aconteceu e restaurar a reputação da academia. Longa-metragem de ação estrelado pelo ator e cinco vezes campeão mundial de artes marciais Jet Li, a estrela asiática mais conhecida depois de Jackie Chan. Li apareceu em filmes como 'Lethal Weapon 4', 'Romeo Must Die' ou 'The Kiss of the Dragon'.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 11 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Kung Fu pôsters/kung fu11.jpg" class="card-img-top" alt="Kung Fu Fusão">
        <div class="card-body text-center">
          <h5 class="card-title">Kung Fu Fusão</h5>
          <p><strong>Ano:</strong> 2004</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=8UwNoy2KRS4" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like11" class="like-checkbox">
          <label for="like11" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes11">
            <p><strong>Classificação:</strong> 14 anos</p>
            <p><strong>Duração:</strong> 1h 39m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Ao tentarem enganar os residentes de Pig Sty Alley, fingindo ser de uma gangue, o estranho Sing e seu amigo idiota Bones são surpreendidos pelos verdadeiros bandidos. Ameaçados, são defendidos por um grande mestre em artes marciais.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 12 -->
<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Kung Fu pôsters/kung fu12.jpg" class="card-img-top" alt="Operação Invasão">
    <div class="card-body text-center">
      <h5 class="card-title">Operação Invasão</h5>
      <p><strong>Ano:</strong> 2011</p>
        <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=m6Q7KnXpNOg" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like12" class="like-checkbox">
          <label for="like12" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes12">
        <p><strong>Classificação:</strong> 16 anos</p>
        <p><strong>Duração:</strong> 1h 41m</p>
        <p><strong>Onde Assistir:</strong> Prime Video</p>
        <p><strong>Enredo:</strong>O chefe da máfia mais perigosa de toda a Indonésia e seu grupo de assassinos se escondem em um edifício. Vinte policiais treinados entram no prédio para capturá-los e eliminar tudo e todos que cruzem seu caminho.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Fechar</button>
      </div>
    </div>
  </div>
</div> 

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Kung Fu pôsters/kung fu13.jpg" class="card-img-top" alt="Operação Invasão 2">
    <div class="card-body text-center">
      <h5 class="card-title">Operação Invasão 2</h5>
      <p><strong>Ano:</strong> 2014</p>
        <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=PQ6yUHHfZ04" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like13" class="like-checkbox">
          <label for="like13" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes13">
        <p><strong>Classificação:</strong> 18 anos</p>
        <p><strong>Duração:</strong> 2h 30m</p>
        <p><strong>Onde Assistir:</strong> Prime Video</p>
        <p><strong>Enredo:</strong>O grupo SWAT pensou que estava tudo acabado após lutar contra gângsteres em um complexo criminal. O que os policiais não sabiam é que estavam lidando com subordinados. Assim, Rama é imediatamente recrutado pela Inteligência da polícia de Jacarta para embarcar em uma missão e destruir a corrupção policial na cidade. Ele aceita a proposta e, disfarçado, ganha a confiança do filho do chefão de uma das duas famílias que comandam o crime organizado na cidade.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Kung Fu pôsters/kung fu14.jpg" class="card-img-top" alt="Enter the Fat Dragon">
    <div class="card-body text-center">
      <h5 class="card-title">Enter the Fat Dragon</h5>
      <p><strong>Ano:</strong> 2020</p>
       <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=ZiQYl3aHyVU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like14" class="like-checkbox">
          <label for="like14" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes14">
        <p><strong>Classificação:</strong> livre</p>
        <p><strong>Duração:</strong> 1h 36m</p>
        <p><strong>Onde Assistir:</strong> Prime Video</p>
        <p><strong>Enredo:</strong>OEnter the Fat Dragon é um filme de comédia de artes marciais de Hong Kong de 2020 dirigido por Kenji Tanigaki e Aman Chang a partir de um roteiro e co-estrelado por Wong Jing, que também atuou e produziu, ao lado de Connie Wong e do ator principal Donnie Yen. As co-estrelas incluem Teresa Mo e Niki Chow. </p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Kung Fu pôsters/kung fu15.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">O Mestre Invencível</h5>
      <p><strong>Ano:</strong> 1978</p>
       <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=WSu-9X8NF9k" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like15" class="like-checkbox">
          <label for="like15" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes15">
        <p><strong>Classificação:</strong> 12 anos</p>
        <p><strong>Duração:</strong> 1h 51m</p>
        <p><strong>Onde Assistir:</strong> Prime Video</p>
        <p><strong>Enredo:</strong>Para disciplinar Wong Fei-Hung, seu pai o entrega ao mestre So Hi, de métodos rígidos, que não agradam a Wong. Mas ele se torna aluno dedicado após ser humilhado por Thunderleg, um criminoso contratado para matar seu pai.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Kung Fu pôsters/kung fu16.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Kung-Fu Futebol Clube</h5>
      <p><strong>Ano:</strong> 2001 </p>
        <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=ZrVtiz-0JZQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like16" class="like-checkbox">
          <label for="like16" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes16">
        <p><strong>Classificação:</strong> 12 anos</p>
        <p><strong>Duração:</strong> 1h 53m</p>
        <p><strong>Onde Assistir:</strong> Apple Tv </p>
        <p><strong>Enredo:</strong>Sing, que é adepto da prática do kung fu shaolin, resolve usar os seus chutes poderosos em outro esporte. Ele reúne os amigos lutadores e monta um time de futebol que consegue se dar bem no campeonato da cidade.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Kung Fu pôsters/kung fu17.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Big Brother</h5>
      <p><strong>Ano:</strong> 2018 </p>
        <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=7Fm6WFrhRKs" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like17" class="like-checkbox">
          <label for="like17" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes17">
        <p><strong>Classificação:</strong> 12 anos</p>
        <p><strong>Duração:</strong> 1h 41m</p>
        <p><strong>Onde Assistir:</strong> Prime Video </p>
        <p><strong>Enredo:</strong>Um ex-fuzileiro naval e ex-aluno problemático, que retorna à sua antiga escola como professor para uma turma de alunos delinquentes. Ele utiliza métodos de ensino não convencionais para inspirar e guiar os jovens, ao mesmo tempo em que enfrenta um empresário ganancioso e seus capangas, defendendo os alunos em um confronto que testa suas habilidades de luta. </p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Kung Fu pôsters/kung fu18.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Chocolate</h5>
      <p><strong>Ano:</strong> 2008 </p>
       <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=u5oaZmrR7Ak" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like18" class="like-checkbox">
          <label for="like18" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes18">
        <p><strong>Classificação:</strong> 12 anos</p>
        <p><strong>Duração:</strong> 1h 50m</p>
        <p><strong>Onde Assistir:</strong> Prime Video </p>
        <p><strong>Enredo:</strong>Quando Zin, ex-namorada de um chefe da máfia tailandês, se apaixona por Masashi, um gângster japonês na Tailândia, o chefe os expulsa: Masashi para o Japão, e Zin, com sua pequena filha Zen, para morar ao lado de uma escola de artes marciais. Zen é autista, com incríveis reflexos rápidos. Ela assiste os alunos ao lado e os filmes de Muay Thai, absorvendo todas as técnicas. Ela agora é uma adolescente, e sua mãe precisa de quimioterapia. Zin acolheu um garoto gordinho, Moom, que cuida de Zen. Moom encontra um livro listando todos que devem dinheiro a Zin; ele vai até eles, um de cada vez, para coletar o devido, e pagar o tratamento de Zin. Zen, com suas habilidades marciais, torna-se sua executora. Um confronto com o chefe é inevitável.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Kung Fu pôsters/kung fu19.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">O Mestre das Armas </h5>
      <p><strong>Ano:</strong> 2006 </p>
        <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=-yAPht2TjRc" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like19" class="like-checkbox">
          <label for="like19" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes19">
        <p><strong>Classificação:</strong> 14 anos</p>
        <p><strong>Duração:</strong> 2h 21m</p>
        <p><strong>Onde Assistir:</strong> Prime Video </p>
        <p><strong>Enredo:</strong>Após uma terrível tragédia, um lutador de artes marciais isola-se em uma vila remota com o intuito de desenvolver uma nova visão das coisas importantes da vida. Porém, quando ele retorna para a cidade para reconciliar o passado com o presente, acaba tendo que lutar em defesa da honra da China.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Kung Fu pôsters/kung fu20.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Kill Bill - Volume 1 </h5>
      <p><strong>Ano:</strong> 2003 </p>
        <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=_J4Ufh8K390" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
           <div class="like-container">
          <input type="checkbox" id="like20" class="like-checkbox">
          <label for="like20" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes20">
        <p><strong>Classificação:</strong> 18 anos</p>
        <p><strong>Duração:</strong> 1h 51m</p>
        <p><strong>Onde Assistir:</strong> Prime Video </p>
        <p><strong>Enredo:</strong>A ex-assassina conhecida apenas como Noiva acorda de um coma de quatro anos decidida a se vingar de Bill, seu ex-amante e chefe, que tentou matá-la no dia do casamento. Ela está motivada a acertar as contas com cada uma das pessoas envolvidas com a perda da filha, da festa de casamento e dos quatro anos de sua vida. Na jornada, a Noiva é submetida a dores físicas agonizantes ao enfrentar a inescrupulosa gangue de Bill, o Esquadrão Assassino de Víboras Mortais.</p>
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