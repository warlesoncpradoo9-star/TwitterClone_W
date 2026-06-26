<?php

// Verifica se o usuário está autenticado
session_start();

if (!isset($_SESSION['usuario']) || !isset($_SESSION['id_usuario'])) {
    header('Location: index.php?erro=1');
    exit;
}

// Conexão com o banco de dados
require_once('db.class.php');

$id_usuario = intval($_SESSION['id_usuario']);

$seguir_id_usuario = isset($_POST['seguir_id_usuario'])
    ? intval($_POST['seguir_id_usuario'])
    : 0;

// Validação dos IDs recebidos
if ($id_usuario <= 0 || $seguir_id_usuario <= 0 || $id_usuario == $seguir_id_usuario) {
    exit;
}

$objDb = new db();
$link = $objDb->conecta_mysql();

// Registra o relacionamento de seguimento
$sql = "INSERT IGNORE INTO usuarios_seguidores(id_usuario, seguindo_id_usuario)
 VALUES(?, ?)";

$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, 'ii', $id_usuario, $seguir_id_usuario);

mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);