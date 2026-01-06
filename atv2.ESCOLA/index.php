<?php 


$host = "localhost";
$db = "escola_chagas";
$user = "root";
$pass = "";

$conn = new PDO("mysql:host=$host; dbname=$db", $user, $pass);

$escola = "turmas";
$nome = "Piter";
$turma = "Turma C";


// Inserir dados


    $stmt = $conn->prepare("INSERT INTO $escola(nome, turma) VALUES (:nome, :turma)");

    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":turma", $turma);
    $stmt->execute();


// EXIBIR 



$id = 0;

$stmt = $conn->prepare("SELECT * FROM turmas WHERE id > :id");

$stmt->bindParam(":id", $id);

$stmt->execute();

$turmas = $stmt->fetchAll(PDO::FETCH_ASSOC);




?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>ESCOLA TURMAS A E B</h2>

       <table border="1" cellpadding = "8"> 
        <tr>
            <td>ID</td>
            <td>Nome</td>
            <td>TURMA</td>
        </tr>
        
    <?php foreach($turmas as $turma):?>

    <tr>
        <td><?= $turma['id']?></td>
        <td><?= $turma['nome']?></td>
        <td><?= $turma['turma']?></td>
    </tr>

    <?php endforeach ?>

  
</body>
</html>
 
<?php


// TURMA C

$turma = "Turma C";

$stmt = $conn->prepare("SELECT * FROM turmas WHERE turma = :turma");

$stmt->bindParam(":turma", $turma);

$stmt->execute();

$turmas_c = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

  </table>

     <h2>TURMA C</h2>

       <table border="1" cellpadding = "8"> 
        <tr>
            <td>ID</td>
            <td>Nome</td>
            <td>Turma</td>
        </tr>
        
    <?php foreach($turma as $turmaC):?>

    <tr>
        <td><?= $turmaC['id']?></td>
        <td><?= $turmaC['nome']?></td>
        <td><?= $turmaC['turma']?></td>
    </tr>

    <?php endforeach ?>
    </table>
