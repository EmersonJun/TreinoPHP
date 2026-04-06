<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input placeholder="nome" type="text" name="nome">
        <input placeholder="email" type="text" name="email">
        <button type="submit">Enviar</button>
    </form>
</body>
</html>

<?php 

    if(isset($_POST['nome']) && isset($_POST['email'])){
        $nome = $_POST['nome'];
        $email = $_POST['email'];

        if(empty($email) || empty($nome)){
            echo "preenchaos valores";
        } else {
            echo "nome: $nome<br>email: $email";
        }
    }
?>