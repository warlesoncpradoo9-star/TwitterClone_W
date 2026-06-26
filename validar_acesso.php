<?php

// Inicia a sessão do usuário
session_start();

// Conexão com o banco de dados
require_once('db.class.php');

$usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';

// Verifica se os campos foram preenchidos
if ($usuario == '' || $senha == '') {

    header('Location: index.php?erro=1');
    exit;

}

$objDb = new db();
$link = $objDb->conecta_mysql();

// Busca os dados do usuário informado
$sql = "SELECT id, usuario, email, senha, foto_perfil 
        FROM usuarios 
        WHERE usuario = ? 
        LIMIT 1";

$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, 's', $usuario);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$dados_usuario = mysqli_fetch_assoc($resultado);

// Valida a senha e cria a sessão
if ($dados_usuario && password_verify($senha, $dados_usuario['senha'])) {

    $_SESSION['id_usuario'] = $dados_usuario['id'];

    $_SESSION['usuario'] = $dados_usuario['usuario'];

    $_SESSION['email'] = $dados_usuario['email'];

    $_SESSION['foto_perfil'] = $dados_usuario['foto_perfil'];

    header('Location: home.php');

    exit;

}

// Retorna para a tela de login em caso de erro
header('Location: index.php?erro=1');

exit;

?>