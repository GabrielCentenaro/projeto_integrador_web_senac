<?php
session_start();

// Se o usuário já estiver logado, redireciona para index
if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
/* REGRAS CHAVE DE CENTRALIZAÇÃO */
html, body {
    height: 100%; /* Garante que body e html ocupem 100% da viewport */
    margin: 0; 
}

body {
    /* Mantém sua imagem de fundo */
    background: url('login poster/Vitrine de Filmes Kal-El.png') no-repeat center center;
    background-size: cover;
    
    /* CENTRALIZAÇÃO GARANTIDA COM FLEXBOX */
    display: flex; 
    justify-content: center; 
    align-items: center; 
    min-height: 100vh;
    
    /* Tipografia atualizada */
    font-family: 'Poppins', sans-serif;
}

.login-card {
    width: 100%;
    max-width: 400px;
    border-radius: 20px;
    /* Sombra aprimorada */
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    border: none;
    /* Card branco com opacidade para aparecer o fundo, mas mais sólido */
    background: rgba(255,255,255,0.95); 
    padding: 40px; /* Mais espaço interno */
    text-align: center;
}

.login-card h2 {
    font-weight: 800; /* Mais forte */
    font-size: 2.1rem;
    margin-bottom: 30px;
    color: #1f2937;
}

/* Inputs */
.form-control {
    border-radius: 12px;
    padding: 14px 15px; /* Mais alto e confortável */
    margin-bottom: 20px;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #06b6d4; 
    box-shadow: 0 0 0 0.25rem rgba(6, 182, 212, 0.35); 
}

/* Botão Principal */
.btn-primary {
    border-radius: 12px;
    font-weight: 700;
    padding: 14px; /* Mais alto */
    /* Gradiente ciano/azul mais forte */
    background: linear-gradient(90deg, #06b6d4, #0e7490); 
    border: none;
    color: #fff;
    transition: all 0.3s ease;
    text-transform: uppercase;
}

.btn-primary:hover {
    transform: translateY(-2px); 
    /* Sombra de brilho no hover */
    box-shadow: 0 10px 20px rgba(6, 182, 212, 0.5); 
    filter: brightness(1.1); 
}

/* Link Secundário */
.btn-link {
    font-size: 0.95rem;
    text-decoration: none;
    color: #0e7490;
    font-weight: 600;
    transition: color 0.3s;
    margin-top: 15px;
    display: block; /* Garante que ocupe a linha inteira */
}

.btn-link:hover {
    color: #06b6d4;
    text-decoration: underline;
}

/* Estilização de Alertas */
.alert {
    border-radius: 12px;
    font-weight: 600;
    padding: 12px;
    font-size: 0.95rem;
    margin-bottom: 20px !important;
}
.alert-danger {
    background-color: #fcebeb;
    color: #c0392b;
    border: 1px solid #f5b7b1;
}
.alert-success {
    background-color: #e6ffed;
    color: #16a34a;
    border: 1px solid #b7e4c7;
}
</style>
</head>
<body>

<div class="card login-card">

    <!-- Título do login -->
    <h2>Login</h2>

    <?php
    if (isset($_GET['cadastro_ok'])) {
        echo '<div class="alert alert-success text-center mb-3" role="alert">';
        echo 'Cadastro realizado com sucesso! Faça login para continuar.';
        echo '</div>';
    }
    if (isset($_GET['error'])) {
        echo '<div class="alert alert-danger text-center mb-3" role="alert">';
        if ($_GET['error'] == 'senha_invalida') {
            echo 'Senha incorreta. Tente novamente.';
        } elseif ($_GET['error'] == 'usuario_nao_encontrado') {
            echo 'Usuário não encontrado. Verifique seu e-mail ou cadastre-se.';
        }
        echo '</div>';
    }
    ?>

    <form action="autenticar.php" method="POST">
        <div class="mb-3 text-start">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3 text-start">
            <label for="senha" class="form-label">Senha</label>
            <input type="password" class="form-control" id="senha" name="senha" required>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">Entrar</button>
            <a href="cadastrar_usuario.php" class="btn btn-link">Não tenho cadastro</a>
        </div>
    </form>
</div>

</body>
</html>