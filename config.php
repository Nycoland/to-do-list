<?php 

/* Arquivo de configuração e conexão com o banco de dados */

// Configuração do Banco de Dados

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "todolist_db";

// Cria a conexão com o MySQL

$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão

if ($conn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conn->connect_error);
}

?>