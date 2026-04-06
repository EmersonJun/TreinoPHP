<?php 
    $numeros = [1, 2, 3, 4, 5, 6];
    $soma = 0;

    for($i = 0; $i < sizeof($numeros); $i++){
        $soma += $numeros[$i];
    }
    echo "soma: $soma";
?>