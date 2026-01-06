<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "corpo";

$conn = new mysqli($host, $user, $pass, $db);


// $pessoa = "pessoas";
// $nome = "Jhon";
// $cidade= "Rio de Janeiro";
// $idade = 10;
// $email = "jhon0202025@gmail.com";

// $stmt = $conn->prepare("INSERT INTO pessoas(nome, cidade, idade, email) VALUES(?,?,?,?)");

// $stmt->bind_param("ssis", $nome, $cidade, $idade, $email);

// $stmt->execute();

$cidade = "São Paulo";
$idade = 30;

$stmt = $conn->prepare("SELECT * FROM pessoas WHERE cidade = ? AND idade > ?");

$stmt->bind_param("si", $cidade, $idade);

$stmt->execute();

$result = $stmt->get_result();
$humano = $result->fetch_all();

print_r($humano);








// Criação da tabela
// $p = "CREATE TABLE pessoas(
// id_funcio INT AUTO_INCREMENT PRIMARY KEY,
// nome VARCHAR(50),
// cidade VARCHAR(100),
// idade INT,
// email VARCHAR(100)
// )";

// $conn->query($p);

// $conn->close();


