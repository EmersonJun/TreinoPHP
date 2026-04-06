<?php
function calcularSalario($salario, $cargo) {
    $bonus = ($cargo == "gerente") ? 0.20 : 0.10;
    return $salario + ($salario * $bonus);
}

function saudacao($hora) {
    if ($hora >= 5 && $hora < 12) {
        return "Bom dia";
    } elseif ($hora >= 12 && $hora < 18) {
        return "Boa tarde";
    } else {
        return "Boa noite";
    }
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $nome = $_GET["nome"] ?? "";
    $senha = $_GET["senha"] ?? "";
    $cargo = $_GET["cargo"] ?? "";
    $salario = $_GET["salario"] ?? 0;
    $hora = $_GET["hora"] ?? 0;

    if ($senha === "php2025") {
        $salarioFinal = calcularSalario($salario, $cargo);
        $mensagem = saudacao($hora) . ", $nome. Seu salário com bônus é R$ " . number_format($salarioFinal, 2, ",", ".");
    } else {
        $mensagem = "Acesso negado";
    }
}
?>

<form method="get">
    Nome: <input name="nome"><br>
    Senha: <input name="senha"><br>
    Cargo: 
    <select name="cargo">
        <option value="gerente">Gerente</option>
        <option value="funcionario">Funcionário</option>
    </select><br>
    Salário: <input type="number" name="salario"><br>
    Hora: <input type="number" name="hora"><br>
    <button>Enviar</button>
</form>

<p><?= $mensagem ?></p>