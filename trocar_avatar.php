<?php

// Inicia a sessão e verifica se o usuário está logado
session_start();

if(!isset($_SESSION['id_usuario'])){
    exit;
}

// Conexão com o banco de dados
require_once('db.class.php');

$objDb = new db();
$link = $objDb->conecta_mysql();

$id_usuario = intval($_SESSION['id_usuario']);

$avatar = isset($_POST['avatar'])
    ? trim($_POST['avatar'])
    : '';

if($avatar == ''){
    exit;
}

// Atualiza a foto de perfil do usuário
$sql = "UPDATE usuarios
        SET foto_perfil = ?
        WHERE id = ?";

$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param(

    $stmt,
    'si',
    $avatar,
    $id_usuario

);

mysqli_stmt_execute($stmt);

// Atualiza a foto na sessão
$_SESSION['foto_perfil'] = $avatar;

?>