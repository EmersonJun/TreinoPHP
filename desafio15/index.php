<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <H1>coloque suas informacoes</H1>
    <form method="post">
        <input type="text" name="nome" placeholder="nome">
        <input type="number" name="n1" step="0.1" placeholder="nota 1">
        <input type="number" name="n2" step="0.1" placeholder="nota 2">
        <input type="text" name="operacao" placeholder="+ - / *">
        <button type="submit">enviar</button>
    </form>
</body>
</html>

<?php 
    if(isset($_POST['nome']) && isset($_POST['n1']) && isset($_POST['n2']) && isset($_POST['operacao'])){
        $nome = $_POST['nome'];
        $n1 = $_POST['n1'];
        $n2 = $_POST['n2'];
        $operacao = $_POST['operacao'];
        $calculo = 0;

        if(empty($nome) || empty($n1) || empty($n2) || empty($operacao)){
            echo "preencha todos os dados";
        } else {
            switch($operacao){
                case '+':
                    $calculo = $n1 + $n2;
                    break;
                case '-':
                    $calculo = $n1 - $n2;
                    break;
                case '*':
                    $calculo = $n1 * $n2;
                    break;
                case '/':
                    if($n2 == 0){
                        echo "o segundo nome nao pode ser 0";
                    } else {
                        $calculo = $n1 / $n2;
                    }
                    break;
            }
            echo "calculo de $n1 $operacao $n2 = $calculo";
        }
    }
?>