<!DOCTYPE html> 
<html lang="pt-BR"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial
scale=1.0"> 
    <title>Laço For</title> 
</head> 
<body> 
    <h2>Números pares de 1 a 20:</h2> 
 
    <?php
    $i = 0;
    //$n = 0;

    for ($i = 0; $i <=20; $i++) {
        if ($i == 0){
            echo "O numero é ";
        } 
        if ($i % 2 == 0) { 
            echo $i . "<br>"; 
        } 
    } 
    ?> 
</body> 
</html> 