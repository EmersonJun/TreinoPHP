
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="get">
        <input placeholder="nome" type="text" name="nome" id="nome">
        <input placeholder="idade" type="number" name="idade" id="idade">
        <button type="submit">Enviar</button>
    </form>
</body>
</html>

<?php 
if (isset($_GET['nome']) && isset($_GET['idade'])) {
    $idade = $_GET['idade'];
    $nome = $_GET['nome'];

    if(empty ($nome) || empty ($idade)){
        echo "preencha todos os campos";
    } else {
        echo "nome: $nome <br> idade: $idade";
    }
}
?>