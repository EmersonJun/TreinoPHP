<?php 
    $numeros = [1, 2, 33, 4, 5];
    $maior = $numeros[0];

    for($i = 0; $i < sizeof($numeros); $i++){
        if($numeros[$i] > $maior){
            $maior = $numeros[$i];
        }
    }
    echo "maior: $maior";

?>