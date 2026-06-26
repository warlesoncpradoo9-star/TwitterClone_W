<?php

// Classe responsável pela conexão com o banco de dados
class db
{
    private $host = '172.16.18.222';
    private $usuario = 'warleson';
    private $senha = 'warleson';
    private $database = 'warlesonRS';

    // Realiza a conexão com o MySQL
    public function conecta_mysql()
    {
        $con = mysqli_connect(
            $this->host,
            $this->usuario,
            $this->senha,
            $this->database
        );

        if (!$con) {
            die('Erro ao tentar se conectar com o banco de dados: ' . mysqli_connect_error());
        }

        mysqli_set_charset($con, 'utf8mb4');

        return $con;
    }
}