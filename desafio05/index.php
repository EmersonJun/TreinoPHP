<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="get">
        <input placeholder="n1" type="number" name="n1">
        <input placeholder="n2" type="number" name="n2">
        <input placeholder="+ - / *" type="text" name="operacao">
        <button type="submit">enviar</button>
    </form>
</body>
<?php
if (isset($_GET['n1']) && isset($_GET['n2']) && isset($_GET['operacao'])) {
    $n1 = $_GET['n1'];
    $n2 = $_GET['n2'];
    $op = $_GET['operacao'];

    if (empty($n1) && empty($n2) && empty($op)) {
        echo "preencha os valores";
    } else {
        switch ($op) {
            case '+':
                $resultado = $n1 + $n2;
                break;
            case '-':
                $resultado = $n1 - $n2;
                break;
            case '*':
                $resultado = $n1 * $n2;
                break;
            case '/':
                if ($n2 == 0) {
                    echo "n2 nao pode ser 0";
                } else {
                    $resultado = $n1 / $n2;
                }
                break;
        }

        echo "Resultado: $resultado";
    }
}

?>

</html>