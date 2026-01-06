<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "lojinha";

$conn = new mysqli($host, $user, $pass, $db);

// Criação da tabela
// $p = "CREATE TABLE funcionarios_1(
// id_funcio INT AUTO_INCREMENT PRIMARY KEY,
// nome VARCHAR(50),
// funcao_exercida VARCHAR(100),
// renumeracao DECIMAL(10,2),
// data_admissao DATE
// )";

// $funcio = "funcionarios_1";
// $id_funcio = 3;
// $nome = "Carlos";
$funcao_exercida = "Subiu de cargo";
$renumeracao = 1700;

$stmt = $conn->prepare("UPDATE funcionarios_1 SET funcao_exercida = ?, renumeracao = ? WHERE renumeracao < 1500 ");

$stmt->bind_param("sss",$nome, $funcao_exercida, $renumeracao);

$stmt->execute();


// $id = 6;

// $stmt = $conn->prepare("SELECT nome, funcao_exercida, renumeracao FROM funcionarios_1");

// $stmt = $conn->prepare("SELECT * FROM funcionarios_1 WHERE id = ?");

// $stmt->bind_param("issd", $id, $nome, $funcao_exercida, $renumeracao);

// $stmt->execute();

// $result = $stmt->get_result();

// $data = $result->fetch_row();

// print_r($data);

// $stmt = $conn->prepare("INSERT INTO $funcio(nome, funcao_exercida, renumeracao) VALUES(?,?,?)");

// $stmt->bind_param("ssi", $nome, $funcao_exercida, $renumeracao);

// $stmt->execute();

// $conn->query($p);

// $conn->close();