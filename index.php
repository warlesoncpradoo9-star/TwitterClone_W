<?php

// Verifica se houve erro no login
$erro = isset($_GET['erro']) ? intval($_GET['erro']) : 0;

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>W</title>

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">

    <!-- JQUERY -->
    <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>

    <!-- JS -->
    <script src="assets/js/login.js?v=<?php echo time(); ?>"></script>

</head>

<body>

    <main class="container-login">

        <!-- ESQUERDA -->

        <section class="left-login">

            <img src="assets/imagens/logo_w.png" class="logo-login">

        </section>

        <!-- DIREITA -->

        <section class="right-login">

            <div class="form-box">

                <img src="assets/imagens/logo_w.png" class="logo-mobile">

                <h1>
                    Acontecendo agora
                </h1>

                <h2>
                    Entre na sua conta
                </h2>

                <!-- FORMULÁRIO DE LOGIN -->

                <form method="post" action="validar_acesso.php">

                    <input type="text" id="campo_usuario" name="usuario" placeholder="Usuário">

                    <input type="password" id="campo_senha" name="senha" placeholder="Senha">

                    <button type="submit" class="btn-login" id="btn_login">

                        Entrar

                    </button>

                </form>

                <div class="divider">

                    ou

                </div>

                <!-- LINK PARA CADASTRO -->

                <a href="inscrevase.php" class="btn-register">

                    Criar conta

                </a>

                <!-- MENSAGEM DE ERRO -->

                <?php if($erro == 1){ ?>

                <span class="erro">

                    Usuário ou senha inválidos.

                </span>

                <?php } ?>

            </div>

        </section>

    </main>

</body>

</html>