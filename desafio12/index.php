<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="text" name="n1" placeholder="digite a nota 1">
        <input type="text" name="n2" placeholder="digite a nota 2">
        <input type="text" name="n3" placeholder="digite a nota 3">
        <button type="submit">Enviar</button>
    </form>
</body>
</html>

<?php 
    if(isset($_POST['n1']) && isset($_POST['n1']) && isset($_POST['n1'])){
        $n1 = $_POST['n1'];
        $n2 = $_POST['n2'];
        $n3 = $_POST['n3'];
        $media = 0;

        if(empty($n1) || empty($n2) || empty($n3)){
            echo "preencha todos os valores";
        } else {
            $media = ($n1 + $n2 + $n3) / 3;
            if($media >= 7){
                echo "sua nota é: $media";
                echo "aprovado";
            } elseif ($media <= 6.9 && $media >= 5){
                echo "sua nota é: $media";
                echo "recuperacao";
            } elseif ($media <= 4.9 && $media >=0){
                echo "sua nota é: $media";
                echo "reprovado";
            } else {
                echo "nota invalida";
            }
        }

        
    }
?>