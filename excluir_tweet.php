<?php

// Verifica se o usuário está autenticado
session_start();

if(!isset($_SESSION['id_usuario'])){
    header('Location: index.php?erro=1');
    exit;
}

require_once('db.class.php');

$id_usuario = intval($_SESSION['id_usuario']);

$id_tweet = isset($_POST['id_tweet']) ? intval($_POST['id_tweet']) : 0;

// Validação do tweet a ser excluído
if($id_tweet <= 0){
    exit;
}

$objDb = new db();
$link = $objDb->conecta_mysql();

// Exclui o tweet do próprio usuário
$sql = "DELETE FROM tweet
        WHERE id_tweet = ?
        AND id_usuario = ?";

$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, 'ii', $id_tweet, $id_usuario);

mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);

?>