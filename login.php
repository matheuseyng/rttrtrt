<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <!-- RESPONSIVO -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | LOGIPRO</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="login.css">

    <!-- ÍCONE -->
    <link rel="shortcut icon" href="favicon.ico">

</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container-fluid">

            <a class="navbar-brand">
                SISTEMA | LOGIPRO
            </a>

            <div>

                <a href="index.php" class="btn btn-primary me-2">
                    Início
                </a>

                <a href="project.php" class="btn btn-info me-2">
                    Projetos
                </a>

                <a href="home.html" class="btn btn-warning">
                    CRUD
                </a>

            </div>

        </div>

    </nav>

    <!-- CONTEÚDO -->
    <div class="container">

        <div class="login-box">

            <!-- IMAGEM -->
            <img src="minions.png"
                 class="logo img-fluid"
                 alt="Logo do sistema">

            <!-- TÍTULO -->
            <h1 class="titulo">
                Entrar
            </h1>

            <!-- FORMULÁRIO -->
            <form action="testLogin.php" method="post">

                <label>E-mail</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Digite seu e-mail"
                       required>

                <br>

                <label>Senha</label>

                <input type="password"
                       name="senha"
                       class="form-control"
                       placeholder="Digite sua senha"
                       required>

                <br>

                <input type="submit"
                       class="btn btn-success w-100"
                       value="Entrar">

            </form>

        </div>

    </div>

</body>
</html>
