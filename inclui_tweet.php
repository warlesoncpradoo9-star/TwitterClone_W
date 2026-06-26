<?php

// Verifica se o usuário está autenticado
session_start();

if (!isset($_SESSION['usuario']) || !isset($_SESSION['id_usuario'])) {
    header('Location: index.php?erro=1');
    exit;
}

require_once('db.class.php');

$texto_tweet = isset($_POST['texto_tweet']) ? trim($_POST['texto_tweet']) : '';

$id_usuario = intval($_SESSION['id_usuario']);

// Validação do conteúdo da publicação
if ($texto_tweet == '' || mb_strlen($texto_tweet, 'UTF-8') > 140) {
    exit;
}

$objDb = new db();
$link = $objDb->conecta_mysql();

// Salva a publicação no banco de dados
$sql = "INSERT INTO tweet(id_usuario, tweet) VALUES(?, ?)";

$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, 'is', $id_usuario, $texto_tweet);

mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);