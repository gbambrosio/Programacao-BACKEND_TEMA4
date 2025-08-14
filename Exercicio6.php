<!DOCTYPE html> 
<html lang="pt-BR"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial
scale=1.0"> 
    <title>Array Associativo</title> 
</head> 
<body> 
    <h2>Lista de Pessoas:</h2> 
 
    <?php 
    $pessoas = [
        /*"Nome" => "Ana", "Idade" =>25,
        "Nome" => "Carlos", "Idade" =>30,
        "Nome" => "Pedro", "Idade" =>40,*/
        "Ana" => 25, 
        "Carlos" => 30, 
        "Pedro" => 40,
    ]; 
 
    foreach ($pessoas as $x => $y) { 
        //echo "Nome: " . __________ . ", Idade: " . __________ . "<br>";
        echo "Nome: " . $x . ", Idade: " . $y . "<br>"; 
        //echo "Nome: " . {$pessoas['Nome']} . ", Idade: " . {$pessoas['Idade']} . "<br>"; 
    } 
    ?> 
</body> 
</html> 