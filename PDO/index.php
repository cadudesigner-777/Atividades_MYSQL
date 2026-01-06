<?php 


$host = "localhost";
$db = "super_mercado";
$user = "root";
$pass = "";

$conn = new PDO("mysql:host=$host; dbname=$db", $user, $pass);

// PARTE 1


// $produtos = "produtos_mercado";
// $nome = "Boneca";
// $categoria = "Brinquedo";
// $preco = 47;
// $estoque = 8;

// $stmt = $conn->prepare("INSERT INTO $produtos(nome, categoria, preco, estoque) VALUES (:nome, :categoria, :preco, :estoque)");

// $stmt->bindParam(":nome", $nome);
// $stmt->bindParam(":categoria", $categoria);
// $stmt->bindParam(":preco", $preco);
// $stmt->bindParam(":estoque", $estoque);
// $stmt->execute();


// ATUALIZAR O PREÇO
// $id = 7;
// $preco = 18.99;

// $stmt = $conn->prepare("UPDATE produtos_mercado SET preco = :preco WHERE id = :id");
// $stmt->bindParam(":preco", $preco);
// $stmt->bindParam(":id", $id);

// $stmt->execute();

// EXIBIR 


// $id = 0;

// $stmt = $conn->prepare("SELECT * FROM produtos_mercado WHERE id > :id");

// $stmt->bindParam(":id", $id);

// $stmt->execute();

// $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// print_r($data);

// EXIBIR OS ITENS QUE NÃO SEJA BEBIDAS E PREÇO + 20


// $id = 0;
// $categoria = "bebidas";
// $preco = 20;

// $stmt = $conn->prepare("SELECT * FROM produtos_mercado WHERE NOT categoria = :categoria AND preco > :preco");

// $stmt->bindParam(":categoria", $categoria);
// $stmt->bindParam(":preco", $preco);

// $stmt->execute();

// $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// print_r($data);

// DELETAR 

// $estoque = 15;
// $preco = 15;

// $stmt = $conn->prepare("DELETE FROM produtos_mercado WHERE estoque < :estoque AND preco < :preco");

// $stmt->bindParam(":estoque", $estoque);
// $stmt->bindParam(":preco", $preco);

// $stmt->execute();


// EXIBIR TODOS 

// $id = 0;

// $stmt = $conn->prepare("SELECT * FROM produtos_mercado WHERE  id > :id");

// $stmt->bindParam(":id", $id);


// $stmt->execute();

// $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// print_r($data);

