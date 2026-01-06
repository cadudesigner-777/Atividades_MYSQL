<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "loja_online";

$conn = new mysqli($host, $user, $pass, $db);

$p = "CREATE TABLE produtos(
id_produto INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(50),
categoria VARCHAR(100),
quantidade INT,
preco INT
)";

$conn->query($p);

$conn->close();