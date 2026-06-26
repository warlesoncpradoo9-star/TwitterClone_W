<?php

// Verifica mensagens de erro vindas do cadastro
$erro_usuario = isset($_GET['erro_usuario']) ? intval($_GET['erro_usuario']) : 0;
$erro_email = isset($_GET['erro_email']) ? intval($_GET['erro_email']) : 0;

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Criar conta - W</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <div class="container-login">

        <!-- LADO ESQUERDO -->

        <div class="left-login">

            <img src="assets/imagens/logo_w.png" class="logo-login">

        </div>

        <!-- LADO DIREITO -->

        <div class="right-login">

            <div class="form-box">

                <img src="assets/imagens/logo_w.png" class="logo-mobile">

                <h1>Crie sua conta</h1>

                <h2>Cadastre-se agora</h2>

                <!-- FORMULÁRIO DE CADASTRO -->

                <form method="post" action="registra_usuario.php">

                    <input type="text" name="usuario" placeholder="Usuário" required>

                    <?php if($erro_usuario){ ?>

                    <span class="erro">
                        Usuário já existe
                    </span>

                    <?php } ?>

                    <input type="email" name="email" placeholder="E-mail" required>

                    <?php if($erro_email){ ?>

                    <span class="erro">
                        E-mail já cadastrado
                    </span>

                    <?php } ?>

                    <input type="password" name="senha" placeholder="Senha" required>

                    <button type="submit" class="btn-login">
                        Criar conta
                    </button>

                </form>

                <!-- LINK PARA LOGIN -->

                <p class="divider">ou</p>

                <a href="index.php" class="btn-register">
                    Voltar para login
                </a>

            </div>

        </div>

    </div>

</body>

</html>