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

/* === NOVO CARD DE CABEÇALHO (Adicionado para Romance e outras categorias) === */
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

/* REMOVIDO: O estilo do H2 antigo foi substituído pelo .category-header-card h1 */
/* O BLOCO H2 ABAIXO FOI REMOVIDO PARA EVITAR DUPLICIDADE E CONFLITO:
h2 {
    font-weight: bold;
    background: linear-gradient(180deg, #06b6d4, #0e7490);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: block;
    width: fit-content;
    margin-left: auto;
    margin-right: auto;
    text-align: center;
    margin-bottom: 30px;
    padding: 0;
} 
*/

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
        <h1>Filmes de Romance</h1>
        <p>Prepare o lencinho! De histórias de amor, inesquecíveis, a encontros emocionantes, esta seleção traz o melhor do drama e da paixão.</p>
    </div>
  <div class="row g-4" id="accordionRomance">

    <!-- Filme 1 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Romance posters/romance1.jpg" class="card-img-top" alt="Em Algum Lugar do Passado">
        <div class="card-body text-center">
          <h5 class="card-title">Em Algum Lugar do Passado</h5>
          <p><strong>Ano:</strong> 1980</p>
           <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes1">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=9uicvPZSKIM" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like1" class="like-checkbox">
          <label for="like1" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes1">
            <p><strong>Classificação:</strong> livre </p>
            <p><strong>Duração:</strong> 1h 43m </p>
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
        <img src="Romance posters/romance2.jpg" class="card-img-top" alt="A Felicidade Não se Compra">
        <div class="card-body text-center">
          <h5 class="card-title">A Felicidade Não se Compra</h5>
          <p><strong>Ano:</strong> 1946</p>
           <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=8JtA03KfKas" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like2" class="like-checkbox">
          <label for="like2" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes2">
            <p><strong>Classificação:</strong> Livre</p>
             <p><strong>Duração:</strong> 2h 10m</p>
            <p><strong>Onde Assistir:</strong> Plex</p>
            <p><strong>Enredo:</strong> Clarence é um espírito candidato a anjo que recebe a missão de ajudar um homem muito valoroso, porém desiludido. George Bailey está à beira do suicídio quando é salvo por Clarence, que lhe mostra como ele é importante na vida de muitas pessoas.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes2">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 3 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Romance posters/romance3.jpg" class="card-img-top" alt="Um Amor na Itália">
        <div class="card-body text-center">
          <h5 class="card-title">Um Amor na Itália</h5>
          <p><strong>Ano:</strong> 2022</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=b2ovHpCwTLQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like3" class="like-checkbox">
          <label for="like3" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes3">
            <p><strong>Classificação:</strong> 12 anos</p>
             <p><strong>Duração:</strong> 1h 44m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> A gerente de um restaurante ítalo-estadounidense é selecionada para participar de um programa especial de capacitação em Pisa, na Itália, e começa a sonhar com glamour e romance na Europa.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes3">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 4 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Romance posters/romance4.jpg" class="card-img-top" alt="O Mapa das Pequenas Coisas">
        <div class="card-body text-center">
          <h5 class="card-title">O Mapa das Pequenas Coisas</h5>
          <p><strong>Ano:</strong> 2021</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=ZmLxS3Wenu0" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like4" class="like-checkbox">
          <label for="like4" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes4">
            <p><strong>Classificação:</strong> 12 anos</p>
             <p><strong>Duração:</strong> 1h 39m</p>
            <p><strong>Onde Assistir:</strong> Prime Vieo</p>
            <p><strong>Enredo:</strong> Dois adolescente se apaixonam enquanto estão presos em um looping infinito.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes4">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 5 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Romance posters/romance5.jpg" class="card-img-top" alt="Palm Springs">
        <div class="card-body text-center">
          <h5 class="card-title">Palm Springs</h5>
          <p><strong>Ano:</strong> 2020</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=Md2jX4DtlPA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like5" class="like-checkbox">
          <label for="like5" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes5">
            <p><strong>Classificação:</strong> 16 anos</p>
             <p><strong>Duração:</strong> 1h 30m</p>
            <p><strong>Onde Assistir:</strong> Disney +</p>
            <p><strong>Enredo:</strong> Presos em um loop temporal, dois convidados de um casamento começam um romance enquanto vivem o mesmo dia repetidamente.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes5">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 6 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Romance posters/romance6.jpg" class="card-img-top" alt="Adoráveis Mulheres">
        <div class="card-body text-center">
          <h5 class="card-title">Adoráveis Mulheres</h5>
          <p><strong>Ano:</strong> 2019</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=KYjn35w8UxU" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like6" class="like-checkbox">
          <label for="like6" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes6">
            <p><strong>Classificação:</strong> 10 anos </p>
             <p><strong>Duração:</strong> 2h 15m</p>
            <p><strong>Onde Assistir:</strong> apple tv </p>
            <p><strong>Enredo:</strong> Nos anos seguintes à Guerra de Secessão, Jo March e suas duas irmãs voltam para casa quando Beth, a tímida irmã caçula, desenvolve uma doença devastadora que muda para sempre a vida delas.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes6">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 7 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Romance posters/romance7.jpg" class="card-img-top" alt="Afinados no Amor">
        <div class="card-body text-center">
          <h5 class="card-title">Afinados no Amor</h5>
          <p><strong>Ano:</strong> 1998</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=aRi8bCiO6kw" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like7" class="like-checkbox">
          <label for="like7" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes7">
            <p><strong>Classificação:</strong> Livre</p>
             <p><strong>Duração:</strong> 1h 35m</p>
            <p><strong>Onde Assistir:</strong> Hbo Max</p>
            <p><strong>Enredo:</strong> Robbie Hart é um compositor frustrado que canta em festas de casamento. Em uma certa noite ele conhece Julia Sullivan, uma bela garçonete que se saiu muito bem no seu primeiro dia de trabalho. Os dois estão de casamento marcado com outras pessoas, mas o destino lhes reserva uma surpresa romântica. Linda, a noiva de Robbie, o abandona no altar, enquanto Julia descobre que seu noivo é infiel. Com isso, Robbie decide fazer o possível para conquistar a mulher que ama.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes7">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 8 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Romance posters/romance8.jpg" class="card-img-top" alt="Um Lugar Chamado Nothing Hill">
        <div class="card-body text-center">
          <h5 class="card-title">Um Lugar Chamado Nothing Hill</h5>
          <p><strong>Ano:</strong> 1999</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=zb8RPslTrEc" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like8" class="like-checkbox">
          <label for="like8" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes8">
            <p><strong>Classificação:</strong> 12 anos</p>
             <p><strong>Duração:</strong> 2h 04m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> William Thacker é dono de uma livraria em Londres. A monotonia de sua existência é tumultuada romanticamente quando a famosa atriz estadunidense Anna Scott aparece em sua loja. Um encontro fortuito sobre um suco de laranja derramado leva a um beijo que dá início a um caso de amor. Conforme ele e a glamorosa estrela de cinema se aproximam cada vez mais, eles lutam para conciliar seus estilos de vida radicalmente diferentes em nome do amor.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes8">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 9 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Romance posters/romance9.jpg" class="card-img-top" alt="Águas para Elefante">
        <div class="card-body text-center">
          <h5 class="card-title">Águas para Elefante</h5>
          <p><strong>Ano:</strong> 2011</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=MuSAKS5ZGHM" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like9" class="like-checkbox">
          <label for="like9" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes9">
            <p><strong>Classificação:</strong> 14 anos</p>
             <p><strong>Duração:</strong> 2h 00m</p>
            <p><strong>Onde Assistir:</strong> Disney +</p>
            <p><strong>Enredo:</strong> Um estudante de veterinária abandona os estudos após a morte dos pais. Ele passa a acompanhar um circo itinerante, trabalhando como veterinário dos animais, e acaba se apaixonando por uma acrobata.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes9">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 10 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Romance posters/romance10.jpg" class="card-img-top" alt="Como se Fosse a Primeira Vez">
        <div class="card-body text-center">
          <h5 class="card-title">Como se Fosse a Primeira Vez</h5>
          <p><strong>Ano:</strong> 2004</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=YuwH_MHGYdA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like10" class="like-checkbox">
          <label for="like10" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes10">
            <p><strong>Classificação:</strong> Livre </p>
             <p><strong>Duração:</strong> 1h 39m</p>
            <p><strong>Onde Assistir:</strong> Hbo Max</p>
            <p><strong>Enredo:</strong> Henry Roth é um veterinário paquerador que vive no Havaí e famoso pelo grande número de turistas que conquista. Seu novo alvo é Lucy Whitmore, que mora no local e por quem Henry se apaixona perdidamente. No entanto, Lucy sofre de falta de memória de curto prazo e se esquece rapidamente de fatos que acabaram de acontecer. Assim, Henry é obrigado a conquistá-la, dia após dia, para ficar ao seu lado</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes10">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 11 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Romance posters/romance11.jpg" class="card-img-top" alt="Simplesmente Amor">
        <div class="card-body text-center">
          <h5 class="card-title">Simplesmente Amor</h5>
          <p><strong>Ano:</strong> 2003</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=H9Z3_ifFheQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like11" class="like-checkbox">
          <label for="like11" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes11">
            <p><strong>Classificação:</strong> 16 anos</p>
             <p><strong>Duração:</strong> 2h 10m</p>
            <p><strong>Onde Assistir:</strong> Prime Video</p>
            <p><strong>Enredo:</strong> Nove histórias que se entrelaçam mostrando as complexidades da emoção que nos conecta a todos: o amor. Entre os personagens, o belo recém-eleito primeiro-ministro britânico, David, que se apaixona por uma jovem funcionária. Uma desenhista gráfica, Sarah, cuja devoção a seu irmão, doente mental, complica sua vida amorosa. Harry, um homem casado tentado por sua atraente nova secretária. São vidas e amores que se misturam na romântica Londres, e atingem o seu clímax na noite de Natal.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes11">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Filme 12 -->
    <div class="col-md-3 mb-3">
      <div class="card">
        <img src="Romance posters/romance12.jpg" class="card-img-top" alt="Ela">
        <div class="card-body text-center">
          <h5 class="card-title">Ela</h5>
          <p><strong>Ano:</strong> 2013</p>
          <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=TggD91pV6KE" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like12" class="like-checkbox">
          <label for="like12" class="like-label">&#10084;</label>
          </div>
          </div>
          <div class="collapse mt-2" id="detalhes12">
            <p><strong>Classificação:</strong> 14 anos</p>
             <p><strong>Duração:</strong> 2h 06m</p>
            <p><strong>Onde Assistir:</strong> Hbo Max</p>
            <p><strong>Enredo:</strong> O solitário escritor Theodore desenvolve uma relação de amor especial com o novo sistema operacional do seu computador. Surpreendentemente, ele acaba se apaixonando pela voz deste programa, uma entidade intuitiva e sensível chamada Samantha.</p>
            <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes12">Fechar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
  <div class="card">
    <img src="Romance posters/romance13.jpg" class="card-img-top" alt="Tartarugas Até Lá Embaixo">
    <div class="card-body text-center">
      <h5 class="card-title">Tartarugas Até Lá Embaixo</h5>
      <p><strong>Ano:</strong> 2024</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=xMzmbS60eqc" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like13" class="like-checkbox">
          <label for="like13" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes13">
        <p><strong>Classificação:</strong> 12 anos</p>
         <p><strong>Duração:</strong> 1h 51m</p>
        <p><strong>Onde Assistir:</strong> Hbo Max</p>
        <p><strong>Enredo:</strong> Aza Holmes é uma garota de 16 anos que sofre de ansiedade e transtorno obsessivo-compulsivo. Ela se reconecta com um interesse amoroso da infância e vê a chance de encontrar o amor e a felicidade apesar de sua saúde mental.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes13">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Romance posters/romance14.jpg" class="card-img-top" alt="O Mapa das Pequenas Coisas">
    <div class="card-body text-center">
      <h5 class="card-title">O Mapa que Leva Até Você</h5>
      <p><strong>Ano:</strong> 2025</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
        <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Saiba Mais</button>
        <a href="https://www.youtube.com/watch?v=lGizvdT45i0" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
        <div class="like-container">
          <input type="checkbox" id="like14" class="like-checkbox">
          <label for="like14" class="like-label">&#10084;</label>
        </div>
      </div>
      <div class="collapse mt-2" id="detalhes14">
        <p><strong>Classificação:</strong> 14 anos</p>
         <p><strong>Duração:</strong> 1h 38m</p>
        <p><strong>Onde Assistir:</strong> Prime Video</p>
        <p><strong>Enredo:</strong> Heather é uma jovem se aventurando pela Europa com suas melhores amigas antes de iniciar sua vida perfeitamente planejada. Ao conhecer Jack, um rapaz misterioso e carismático, a conexão instantânea entre eles leva os dois a uma jornada emocional inesperada. Segredos, escolhas e verdades escondidas vêm à tona, testando seu relacionamento e mudando sua vida de uma maneira que ela jamais imaginaria.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes14">Fechar</button>
      </div>
    </div>
  </div>
</div>


<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Romance posters/romance15.jpg" class="card-img-top" alt="Rosalina">
    <div class="card-body text-center">
      <h5 class="card-title">Rosalina</h5>
      <p><strong>Ano:</strong> 2022</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=Bw9xfQIw0AA" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like15" class="like-checkbox">
          <label for="like15" class="like-label">&#10084;</label>
          </div>
         </div>
         <div class="collapse mt-2" id="detalhes15">
        <p><strong>Classificação:</strong> 10 anos</p>
         <p><strong>Duração:</strong> 1h 36m</p>
        <p><strong>Onde Assistir:</strong> Amazon Prime</p>
        <p><strong>Enredo:</strong> Inspirado no clássico Romeu e Juliete de Shakespeare, Rosaline é a protagonista deste longa. Ela é prima da Julieta e vê todo o desenrolar da história de um ponto de vista diferente e além disso é ex-namorada de Romeu.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes15">Fechar</button>
      </div>
    </div>
  </div>
</div>

<div class="col-md-3 mb-3">
  <div class="card">
    <img src="Romance posters/romance16.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Ophelia</h5>
      <p><strong>Ano:</strong> 2018</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=MP1PTOiPVQo" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like16" class="like-checkbox">
          <label for="like16" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes16">
        <p><strong>Classificação:</strong> 14 anos</p>
         <p><strong>Duração:</strong> 1h 54m</p>
        <p><strong>Onde Assistir:</strong> Prime Video</p>
        <p><strong>Enredo:</strong> Ofelia, a dama de companhia da Rainha Gertrudes, chama a atenção do Príncipe Hamlet, levando a um amor proibido. À medida que a guerra se aproxima, a luxúria e a traição destroem o Castelo de Elsinor por dentro.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes16">Fechar</button>
      </div>
    </div>
  </div>
</div> 

  <div class="col-md-3 mb-3">
  <div class="card">
    <img src="Romance posters/romance17.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Diário de uma Paixão</h5>
      <p><strong>Ano:</strong> 2004 </p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=DyfWPxB1pZM" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like17" class="like-checkbox">
          <label for="like17" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes17">
        <p><strong>Classificação:</strong> 14 anos</p>
         <p><strong>Duração:</strong> 2h 01m</p>
        <p><strong>Onde Assistir:</strong> Hbo Max </p>
        <p><strong>Enredo:</strong>Na década de 1940, na Carolina do Sul, o operário Noah Calhoun e a rica Allie se apaixonam desesperadamente, mas os pais da jovem não aprovam o namoro. Noah é enviado para lutar na Segunda Guerra Mundial, e parece ser o fim do romance. Enquanto isso, Allie se envolve com outro homem. No entanto, a paixão deles ainda não acabou quando Noah retorna para a pequena cidade anos mais tarde, próximo ao casamento de Allie.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes17">Fechar</button>
      </div>
    </div>
  </div>
</div>

  <div class="col-md-3 mb-3">
  <div class="card">
    <img src="Romance posters/romance18.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">A Forma da Água</h5>
      <p><strong>Ano:</strong> 2017</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=-DTVuQTZr3E" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like18" class="like-checkbox">
          <label for="like18" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes18">
        <p><strong>Classificação:</strong> 16 anos</p>
         <p><strong>Duração:</strong> 2h 03m</p>
        <p><strong>Onde Assistir:</strong> Disney +  </p>
        <p><strong>Enredo:</strong>Década de 60. Em meio aos grandes conflitos políticos e transformações sociais dos Estados Unidos da Guerra Fria, a muda Elisa, zeladora em um laboratório experimental secreto do governo, se encanta com uma criatura fantástica mantida presa e maltratada no local. Para executar um arriscado e apaixonado resgate, ela recorre ao melhor amigo Giles e à colega de turno Zelda, em uma aventura que pode custar muito mais do que o seu emprego.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes18">Fechar</button>
      </div>
    </div>
  </div>
</div>

  <div class="col-md-3 mb-3">
  <div class="card">
    <img src="Romance posters/romance19.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Deixe a Neve Cair</h5>
      <p><strong>Ano:</strong> 2019</p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=UUPPP1ULbtQ" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like19" class="like-checkbox">
          <label for="like19" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes19">
        <p><strong>Classificação:</strong> 12 anos</p>
         <p><strong>Duração:</strong> 1h 32m</p>
        <p><strong>Onde Assistir:</strong> Netflix </p>
        <p><strong>Enredo:</strong>Uma nevasca assola uma pequena cidade na véspera de natal, colocando em jogo amizades, romances e o futuro de um grupo de jovens.</p>
        <button class="btn btn-danger btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes19">Fechar</button>
      </div>
    </div>
  </div>
</div>

  <div class="col-md-3 mb-3">
  <div class="card">
    <img src="Romance posters/romance20.jpg">
    <div class="card-body text-center">
      <h5 class="card-title">Cartas para Julieta</h5>
      <p><strong>Ano:</strong> 2010 </p>
      <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#detalhes20">Saiba Mais</button>
          <a href="https://www.youtube.com/watch?v=WZPu_82sBZY" target="_blank" class="btn btn-warning btn-sm">Assistir Trailer</a>
          <div class="like-container">
          <input type="checkbox" id="like20" class="like-checkbox">
          <label for="like20" class="like-label">&#10084;</label>
          </div>
          </div>
        <div class="collapse mt-2" id="detalhes20">
        <p><strong>Classificação:</strong> 10 anos</p>
         <p><strong>Duração:</strong> 1h 45m</p>
        <p><strong>Onde Assistir:</strong> Prime Video</p>
        <p><strong>Enredo:</strong>Em visita à cidade italiana de Verona com seu noivo ocupado, uma jovem chamada Sophie visita um muro onde os desiludidos deixam cartas para a trágica heroína de Shakespeare, Julieta Capuleto. Ao encontrar uma dessas cartas, de 1957, a jovem decide escrever à autora, Claire. Inspirada pela atitude de Sophie, Claire decide procurar por seu antigo amor.</p>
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