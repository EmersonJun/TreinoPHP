<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="text" name="nome" placeholder="nome">
        <input type="text" name="email" placeholder="email">
        <input type="text" name="senha" placeholder="senha">
        <button type="submit">Enviar</button>
    </form>
</body>
</html>

<?php
$senhacor = 123;
$emailCor = "emerson@gmail.com";

    if(isset($_POST['nome']) && isset($_POST['email']) && isset($_POST['senha'])){
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        if(empty($nome) || empty($email) || empty($senha)){
            echo "preencha tudo";
        } else if($senha != $senhacor || $email != $emailCor){
                echo "senha ou email incorretos";
            
        } else if(!preg_match("/^[a-zA-Z ]+$/", $nome)){
            echo "nome so pode conter letras";
        } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            echo "email invalido";
        } else {
            echo "email: $email<br>nome: $nome";
        }
    }
?>