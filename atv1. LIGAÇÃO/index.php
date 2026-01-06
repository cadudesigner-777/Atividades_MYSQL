<?php 


$host = "localhost";
$db = "super_mercado";
$user = "root";
$pass = "";

$conn = new PDO("mysql:host=$host; dbname=$db", $user, $pass);


// EXIBIR 


$id = 0;

$stmt = $conn->prepare("SELECT * FROM produtos_mercado WHERE id > :id");

$stmt->bindParam(":id", $id);

$stmt->execute();

$conects = $stmt->fetchAll(PDO::FETCH_ASSOC);




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Itens Cadastrados</h2>


    <table border="1" cellpadding = "8"> 
        <tr>
            <td>ID</td>
            <td>Nome</td>
            <td>Categoria</td>
            <td>Preço</td>
        </tr>
        
    <?php foreach($conects as $conect):?>

    <tr>
        <td><?= $conect['id']?></td>
        <td><?= $conect['nome']?></td>
        <td><?= $conect['categoria']?></td>
        <td><?= $conect['preco']?></td>
    </tr>

    <?php endforeach ?>
    </table>

</body>
</html>