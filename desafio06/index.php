<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="get">
        <input type="text" name="nomes">
        <button type="submit">Adicionar +</button>
    </form>
</body>
</html>

<?php 
    $nomes = ['nan', 'nanaa', 'ana', 'nanaaaa', 'p'];
    for($i = 0; $i < sizeof($nomes); $i++){
        echo "$nomes[$i]<hr >";
    }
?>