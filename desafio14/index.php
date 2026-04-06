<?php 
    $notas = [
        ["nome" => "Ana", "nota" => 8],
        ["nome" => "João", "nota" => 5],
        ["nome" => "Maria", "nota" => 7],
        ["nome" => "Carlos", "nota" => 6]
    ];
    $maior = $notas[0]['nota'];
    $menor = $notas[0]['nota'];
    $soma = 0;

    echo "Alunos aprovados<hr>";
    foreach($notas as $n){
        if($n['nota'] >= 6){
            echo "<br>". $n['nome'] ."<br>";
        }
    }

    
    for($i = 0; $i < count($notas); $i++){
        $nota = $notas[$i]['nota'];
        $soma += $nota;

        if($maior < $nota){
            $maior = $nota;  
        }

        if($menor > $nota){
            $menor = $nota;  
        }

        $media = $soma / count($notas);

    }
    echo "<br><hr><br>";
    echo "maior nota: $maior <br>";
    echo "menor nota: $menor <br>";
    echo "media geral: $media <br>";
?>