<?php
$produtos = [];
$quantidades = [];
$listaFinal = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $produtos = $_POST["produto"] ?? [];
    $quantidades = $_POST["quantidade"] ?? [];

    foreach ($produtos as $index => $nome) {
        $nome = trim($nome);
        $qtd = trim($quantidades[$index]);

        if ($nome != "" && is_numeric($qtd) && $qtd > 0) {
            $listaFinal[] = [
                "nome" => htmlspecialchars($nome),
                "quantidade" => (int)$qtd
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Adicione itens na lista</h1>
    <form method="post">
        <?php for ($i = 0; $i < 5; $i++): ?>
            <div>
                <input type="text" name="produto[]" placeholder="Produto">
                <input type="number" name="quantidade[]" placeholder="Quantidade">
            </div>
        <?php endfor; ?>

        <button type="submit">Adicionar</button>
    </form>

    <?php if (!empty($listaFinal)): ?>
        <h2>Sua Lista</h2>

        <table>
            <tr>
                <th>Produto</th>
                <th>Quantidade</th>
            </tr>

            <?php foreach ($listaFinal as $item): ?>
                <tr>
                    <td><?= $item["nome"] ?></td>
                    <td><?= $item["quantidade"] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>

</html>

