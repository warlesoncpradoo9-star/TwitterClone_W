<?php

require_once('db.class.php');

$usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';

if ($usuario == '' || $email == '' || $senha == '') {

    header('Location: inscrevase.php');
    exit;

}

$objDb = new db();
$link = $objDb->conecta_mysql();

$usuario_existe = false;
$email_existe = false;

// VERIFICA USUÁRIO 

$sql = "SELECT id FROM usuarios WHERE usuario = ? LIMIT 1";

$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, 's', $usuario);

mysqli_stmt_execute($stmt);

mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {

    $usuario_existe = true;

}

mysqli_stmt_close($stmt);

// VERIFICA EMAIL 

$sql = "SELECT id FROM usuarios WHERE email = ? LIMIT 1";

$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param($stmt, 's', $email);

mysqli_stmt_execute($stmt);

mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {

    $email_existe = true;

}

mysqli_stmt_close($stmt);

// ERROS 

if ($usuario_existe || $email_existe) {

    $retorno_get = '';

    if ($usuario_existe) {

        $retorno_get .= 'erro_usuario=1&';

    }

    if ($email_existe) {

        $retorno_get .= 'erro_email=1&';

    }

    header('Location: inscrevase.php?' . $retorno_get);

    exit;

}

// SENHA 

$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

// AVATAR ALEATÓRIO 

$avatares = [

    'assets/imagens/1.png',
    'assets/imagens/2.png',
    'assets/imagens/3.png',
    'assets/imagens/4.png',
    'assets/imagens/5.png',
    'assets/imagens/6.png',
    'assets/imagens/7.png',
    'assets/imagens/8.png',
    'assets/imagens/9.png',
    'assets/imagens/10.png',
    'assets/imagens/11.png',
    'assets/imagens/12.png',
    'assets/imagens/13.png',
    'assets/imagens/14.png',
    'assets/imagens/15.png',
    'assets/imagens/16.png',

];

$foto_perfil = $avatares[array_rand($avatares)];

// CADASTRO 

$sql = "INSERT INTO usuarios(usuario, email, senha, foto_perfil) 
        VALUES(?, ?, ?, ?)";

$stmt = mysqli_prepare($link, $sql);

mysqli_stmt_bind_param(

    $stmt,
    'ssss',
    $usuario,
    $email,
    $senha_hash,
    $foto_perfil

);

if (mysqli_stmt_execute($stmt)) {

    header('Location: index.php');
    exit;

} else {

    echo 'Erro ao registrar o usuário.';

}

mysqli_stmt_close($stmt);

?>