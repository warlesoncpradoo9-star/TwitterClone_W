<?php

// Conexão com o banco de dados
require_once('db.class.php');

$objDb = new db();
$link = $objDb->conecta_mysql();

// Busca os 10 usuários mais recentes
$sql = "SELECT id, usuario, email FROM usuarios ORDER BY id DESC LIMIT 10";

$resultado = mysqli_query($link, $sql);

// Exibe os dados encontrados
if ($resultado) {

    while ($linha = mysqli_fetch_assoc($resultado)) {

        echo 'ID: ' . $linha['id'] . '<br>';

        echo 'Usuário: ' . htmlspecialchars($linha['usuario']) . '<br>';

        echo 'Email: ' . htmlspecialchars($linha['email']) . '<br><br>';

    }

} else {

    echo 'Erro na execução da consulta.';

}