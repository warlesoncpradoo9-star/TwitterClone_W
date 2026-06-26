<?php

session_start();

if (!isset($_SESSION['usuario']) || !isset($_SESSION['id_usuario'])) {

    header('Location: index.php?erro=1');

    exit;

}

require_once('db.class.php');

$id_usuario = intval($_SESSION['id_usuario']);

// FOTO PERFIL 

$objDb = new db();

$link = $objDb->conecta_mysql();

$foto = 'assets/imagens/avatar.png';

$sql = "SELECT foto_perfil
        FROM usuarios
        WHERE id = $id_usuario";

$resultado_foto = mysqli_query($link, $sql);

if($resultado_foto){

    $dados_foto = mysqli_fetch_assoc($resultado_foto);

    if(!empty($dados_foto['foto_perfil'])){

        $foto = $dados_foto['foto_perfil'];

    }

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Procurar Pessoas</title>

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

            <ul class="nav navbar-nav navbar-right">

                <li>

                    <a href="home.php">

                        <span class="glyphicon glyphicon-home"></span>
                        Home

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

                        <img src="<?php echo $foto; ?>" class="avatar-perfil">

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

            <div class="panel panel-default">

                <div class="panel-body">

                    <h1 class="titulo-pagina">

                        Descubra pessoas

                    </h1>

                    <form id="form_procurar_pessoas">

                        <div class="area-busca">

                            <input type="text" name="nome_pessoa" id="nome_pessoa" class="form-control"
                                placeholder="Pesquisar usuário">

                            <button type="button" class="btn btn-tweet" id="btn_procurar_pessoa">

                                Buscar

                            </button>

                        </div>

                    </form>

                </div>

            </div>

            <!-- RESULTADOS -->

            <div id="pessoas"></div>

        </div>

        <!-- DIREITA -->

        <div class="col-md-3">

            <div class="panel panel-default card-descobrir-mini">

                <div class="panel-body text-center">

                    <div class="icone-descobrir-mini">

                        <span class="glyphicon glyphicon-user"></span>

                    </div>

                    <h3 class="titulo-descobrir-mini">

                        Explore usuários

                    </h3>

                    <p class="texto-descobrir-mini">

                        Pesquise pessoas, encontre perfis interessantes e aumente sua rede.

                    </p>

                    <a href="home.php" class="btn btn-explorar-mini">

                        Voltar para home

                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- SCRIPT -->

    <script src="assets/js/script.js?v=<?php echo time(); ?>"></script>

</body>

</html>