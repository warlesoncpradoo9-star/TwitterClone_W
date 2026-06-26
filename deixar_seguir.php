<?php

// Verifica se o usuário está autenticado
session_start();

if(!isset($_SESSION['usuario']) || !isset($_SESSION['id_usuario'])){
    header('Location: index.php?erro=1');
    exit;
}

require_once('db.class.php');

$id_usuario = intval($_SESSION['id_usuario']);

$deixar_seguir_id_usuario = isset($_POST['deixar_seguir_id_usuario'])
    ? intval($_POST['deixar_seguir_id_usuario'])
    : 0;

// Validação do usuário a deixar de seguir
if($deixar_seguir_id_usuario <= 0){
    exit;
}

$objDb = new db();

$link = $objDb->conecta_mysql();

// Remove o relacionamento de seguimento
$sql = "DELETE FROM usuarios_seguidores
        WHERE id_usuario = ?
        AND seguindo_id_usuario = ?";

$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param(
    $stmt,
    'ii',
    $id_usuario,
    $deixar_seguir_id_usuario
);

mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);

?>