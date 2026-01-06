<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "super_mercado";

$conn = new mysqli($host, $user, $pass, $db);



// $produtos = "produtos_mercado";
// $nome = "";
// $categoria = "limpeza";
// $preco = 25;
// $estoque = "";
// $contratante = "Diversos";


// $stmt = $conn->prepare("UPDATE produtos_mercado SET contratante = ? WHERE categoria = ?");

// $stmt->bind_param("ss", $contratante, $categoria);

// $stmt->execute();



// $categoria = "alimentos";
// $preco = 9.90;

// $stmt = $conn->prepare("UPDATE produtos_mercado SET preco = ? WHERE categoria = ?");

// $stmt->bind_param("is", $preco, $categoria);

// $stmt -> execute();




// $stmt = $conn->prepare("INSERT INTO $produtos(nome, categoria, preco, estoque) VALUES(?,?,?)");

// $stmt->bind_param("ssi", $nome, $funcao_exercida, $renumeracao);

// $stmt->execute();

// $id = 7;
// $preco = 12.90;

// $stmt = $conn->prepare("")


// $id = 10;
// $estoque = 290;

// $stmt = $conn->prepare("UPDATE produtos_mercado SET estoque = ? WHERE id = ?");

// $stmt->bind_param("ii", $estoque, $id);

// $stmt -> execute();
// $estoque = 5;
// $preco = 3;
// $stmt = $conn->prepare("SELECT * FROM produtos_mercado WHERE estoque < ? OR preco > ?");

// $stmt->bind_param("ii", $estoque, $preco);
// $stmt->execute();
// $result = $stmt->get_result();
// $produto2 = $result->fetch_all();
// print_r($produto2);


// $produtos = "itens_descontinuados";
// $nome = "Arroz";
// $categoria = "Alimentos";
// $preco = 9;
// $motivo = "Baixo estoque";
// $data_remocao = "2025-11-17";

// $stmt = $conn->prepare("INSERT INTO $produtos(nome, categoria, preco, motivo, data_remocao)VALUES (?,?,?,?,?)");

// $stmt->bind_param("ssiss", $nome, $categoria, $preco, $motivo, $data_remocao);
// $stmt->execute();

$stmt = $conn->prepare("DELETE FROM super_mercado WHERE id = ?");

$stmt->bind_param("i", $id);
$stmt->execute();
// $preco = 5;
// $categoria = "bebidas";

// $stmt = $conn->prepare("SELECT * FROM produtos_mercado WHERE preco > ? AND NOT categoria = ?");

// $stmt->bind_param("is", $preco, $categoria);

// $stmt->execute();

// $result = $stmt->get_result();
// $produtos1 = $result->fetch_all();

// print_r($produtos1);







