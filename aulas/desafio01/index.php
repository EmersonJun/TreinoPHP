<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="text" name="nome">
        <input type="number" name="idade">
        <button type="submit">enviar</button>
    </form>
</body>
</html>

<?php 
    if(isset($_POST['nome']) && isset($_POST['idade'])){
        $nome = $_POST['nome'];
        $idade = $_POST['idade'];

        if(empty($nome) || empty($idade)){
            echo "preencha tudo";
        } else {
            echo "<br><h3>$nome com $idade anos</h3>"; 
            $usuario_input = "<h1>Seja bem vindo</h1>";
            echo htmlspecialchars($usuario_input, ENT_QUOTES, 'UTF-8');
        }
    }
?>