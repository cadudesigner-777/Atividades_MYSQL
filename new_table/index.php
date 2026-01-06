<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "new_table";

$conn = new mysqli($host, $user, $pass, $db);

$table_1 = "CREATE TABLE clientes(
id_cliente INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(50),
email VARCHAR(50),
telefone INT,
cidade TEXT
)";

$conn->query($table_1);

$conn->close();