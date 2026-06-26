<?php

session_start();

if(!isset($_SESSION['usuario']) || !isset($_SESSION['id_usuario'])){
    header('Location: index.php?erro=1');
    exit;
}

require_once('db.class.php');

$objDb = new db();
$link = $objDb->conecta_mysql();

$id_usuario = intval($_SESSION['id_usuario']);

/* FOTO PERFIL */

$foto = 'assets/imagens/avatar.png';

$sql = "SELECT foto_perfil
        FROM usuarios
        WHERE id = $id_usuario";

$resultado_foto = mysqli_query($link, $sql);

if($resultado_foto){

    $dados_foto = mysqli_fetch_assoc($resultado_foto);

    if(isset($dados_foto['foto_perfil']) && !empty($dados_foto['foto_perfil'])){

        $foto = $dados_foto['foto_perfil'];

    }

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>W</title>

    <!-- JQUERY -->
    <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>

    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">

</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar navbar-inverse navbar-fixed-top navbar-wsocial">

        <div class="container">

            <div class="navbar-header">

                <a class="navbar-brand" href="home.php">

                    <img src="assets/imagens/logo_w.png" class="logo-navbar">

                </a>

            </div>

            <!-- MENU -->

            <ul class="nav navbar-nav navbar-right">

                <li>

                    <a href="procurar_pessoas.php">

                        <span class="glyphicon glyphicon-search"></span>
                        Pessoas

                    </a>

                </li>

                <li>

                    <a href="sair.php">

                        <span class="glyphicon glyphicon-log-out"></span>
                        Sair

                    </a>

                </li>

            </ul>

        </div>

    </nav>

    <!-- CONTEÚDO -->

    <div class="container conteudo">

        <!-- ESQUERDA -->

        <div class="col-md-3">

            <div class="panel panel-default">

                <div class="panel-body">

                    <div class="perfil-box">

                        <img src="<?php echo $foto; ?>" class="avatar-perfil avatar-click" id="abrirAvatares">

                        <h4 class="nome-perfil">

                            <?php echo htmlspecialchars($_SESSION['usuario']); ?>

                        </h4>

                    </div>

                    <div id="painel_totalizadores"></div>

                </div>

            </div>

        </div>

        <!-- CENTRO -->

        <div class="col-md-6">

            <!-- PUBLICAÇÃO -->

            <div class="panel panel-default">

                <div class="panel-body">

                    <form id="form_tweet">

                        <div class="area-busca">

                            <input type="text" id="texto_tweet" name="texto_tweet" class="form-control"
                                placeholder="O que está acontecendo agora?" maxlength="140">

                            <button class="btn btn-tweet" id="btn_tweet" type="button">

                                Publicar

                            </button>

                        </div>

                    </form>

                    <p id="contador">

                        140 caracteres restantes

                    </p>

                </div>

            </div>

            <!-- TWEETS -->

            <div id="tweets" class="list-group"></div>

        </div>

        <!-- DIREITA -->

        <div class="col-md-3">

            <div class="panel panel-default card-descobrir-mini">

                <div class="panel-body text-center">

                    <div class="icone-descobrir-mini">

                        <span class="glyphicon glyphicon-user"></span>

                    </div>

                    <h3 class="titulo-descobrir-mini">

                        Descubra pessoas

                    </h3>

                    <p class="texto-descobrir-mini">

                        Encontre novos usuários e siga pessoas.

                    </p>

                    <a href="procurar_pessoas.php" class="btn btn-explorar-mini">

                        Explorar

                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- MODAL EXCLUIR -->

    <div id="modalExcluir" class="modal-excluir">

        <div class="box-excluir">

            <h3>

                Excluir publicação?

            </h3>

            <p>

                Essa ação não poderá ser desfeita.

            </p>

            <div class="acoes-excluir">

                <button id="cancelarExclusao" class="btn-cancelar">

                    Cancelar

                </button>

                <button id="confirmarExclusao" class="btn-confirmar">

                    Excluir

                </button>

            </div>

        </div>

    </div>

    <!-- MODAL AVATARES -->

    <div id="modalAvatares" class="modal-avatares">

        <div class="box-avatares">

            <h3>

                Escolha seu avatar

            </h3>

            <div class="lista-avatares">

                <?php for($i = 1; $i <= 16; $i++){ ?>

                <img src="assets/imagens/<?php echo $i; ?>.png" class="avatar-opcao"
                    data-avatar="assets/imagens/<?php echo $i; ?>.png">

                <?php } ?>

            </div>

        </div>

    </div>

    <!-- BOOTSTRAP JS -->

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js">
    </script>

    <!-- SCRIPT -->

    <script src="assets/js/script.js?v=<?php echo time(); ?>"></script>

</body>

</html>