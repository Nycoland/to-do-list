<?php
$servername = "localhost";
$username = "root";
$password = "";


$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}


$sql = "CREATE DATABASE IF NOT EXISTS todolist_db";
if ($conn->query($sql) === TRUE) {
    echo "Banco de dados criado com sucesso ou já existente.\n";
} else {
    echo "Erro ao criar banco de dados: " . $conn->error . "\n";
}


$conn->select_db("todolist_db");


$sql = "CREATE TABLE IF NOT EXISTS tarefas (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(255) NOT NULL,
    concluida TINYINT(1) DEFAULT 0,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Tabela 'tarefas' criada com sucesso ou já existente.\n";
} else {
    echo "Erro ao criar tabela: " . $conn->error . "\n";
}

$conn->close();
?>
