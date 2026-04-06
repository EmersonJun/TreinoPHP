<?php 
    $notas = [
        ["nome" => "Ana", "nota" => 8],
        ["nome" => "João", "nota" => 5],
        ["nome" => "Maria", "nota" => 7],
        ["nome" => "Carlos", "nota" => 6]
    ];


    echo "Alunos aprovados<hr>";
    foreach($notas as $n){
        if($n['nota'] >= 6){
            echo "<br>". $n['nome'] ."<br>";
        }
    }

?>