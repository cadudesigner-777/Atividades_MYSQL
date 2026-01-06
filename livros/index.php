<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "livros";

$conn = new mysqli($host, $user, $pass, $db);

// Criação da tabela
// $p = "CREATE TABLE produtos(
// id INT AUTO_INCREMENT PRIMARY KEY,
// titulo VARCHAR(50),
// autor VARCHAR(100),
// ano_publicado DECIMAL(10,2),
// preco INT
// )";

// Dados da tabela
$livros = "produto";
$titulo = "Princesa e o sapo";
$autor = "Disney";
$ano_publicado = 2018;
$preco = 17;

// Inserir dados

// $sql = "INSERT INTO $livros(titulo, autor, ano_publicado, preco) 
// VALUES('$titulo', '$autor', '$ano_publicado', '$preco')";

$sql = "SELECT * FROM produto";

$resul = $conn->query($sql);
$conn->close();

$itens = $resul->fetch_assoc();
$itens = $resul->fetch_all();

print_r($itens);