<?php

session_start();

if(!isset($_SESSION['id_usuario'])){
    exit;
}

require_once('db.class.php');

$id_usuario = intval($_SESSION['id_usuario']);

$objDb = new db();
$link = $objDb->conecta_mysql();


// POSTS

$sql = "SELECT COUNT(*) AS total_posts
        FROM tweet
        WHERE id_usuario = ?";

$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, 'i', $id_usuario);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$dado = mysqli_fetch_assoc($resultado);

$total_posts = $dado['total_posts'];

mysqli_stmt_close($stmt);


// SEGUINDO

$sql = "SELECT COUNT(*) AS total_seguindo
        FROM usuarios_seguidores
        WHERE id_usuario = ?";

$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, 'i', $id_usuario);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$dado = mysqli_fetch_assoc($resultado);

$total_seguindo = $dado['total_seguindo'];

mysqli_stmt_close($stmt);


// SEGUIDORES

$sql = "SELECT COUNT(*) AS total_seguidores
        FROM usuarios_seguidores
        WHERE seguindo_id_usuario = ?";

$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, 'i', $id_usuario);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$dado = mysqli_fetch_assoc($resultado);

$total_seguidores = $dado['total_seguidores'];

mysqli_stmt_close($stmt);

?>

<div class="estatisticas-perfil">

    <div class="item-estatistica">

        <span class="numero-estatistica">

            <?= $total_posts ?>

        </span>

        <span class="texto-estatistica">

            Tweets

        </span>

    </div>

    <div class="item-estatistica">

        <span class="numero-estatistica">

            <?= $total_seguidores ?>

        </span>

        <span class="texto-estatistica">

            Seguidores

        </span>

    </div>

    <div class="item-estatistica">

        <span class="numero-estatistica">

            <?= $total_seguindo ?>

        </span>

        <span class="texto-estatistica">

            Seguindo

        </span>

    </div>

</div>