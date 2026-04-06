<?php
// Lista fixa de filmes
$filmes = [
    "Interestelar",
    "Matrix",
    "O Poderoso Chefão",
    "Clube da Luta",
    "Vingadores: Ultimato",
    "Batman: O Cavaleiro das Trevas",
    "Forrest Gump",
    "A Origem",
    "Gladiador",
    "Titanic"
];

// Pegando a busca (GET)
$busca = $_GET['busca'] ?? "";

// Removendo espaços desnecessários
$busca = trim($busca);

// Lista final
$resultados = [];

if ($busca === "") {
    $resultados = $filmes;
} else {
    foreach ($filmes as $filme) {
        if (stripos($filme, $busca) !== false) {
            $resultados[] = $filme;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Busca de Filmes</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            text-align: center;
        }

        h1 {
            margin-top: 30px;
        }

        form {
            margin: 20px;
        }

        input {
            padding: 10px;
            width: 250px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            padding: 10px 20px;
            border: none;
            background: #333;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }

        .filmes {
            margin-top: 30px;
        }

        .filme {
            background: white;
            margin: 10px auto;
            padding: 15px;
            width: 300px;
            border-radius: 10px;
            box-shadow: 0px 0px 5px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<h1>🎬 Buscar Filmes</h1>

<form method="get">
    <input type="text" name="busca" placeholder="Digite um filme..."
           value="<?= htmlspecialchars($busca) ?>">
    <button type="submit">Buscar</button>
</form>

<div class="filmes">

<?php if (!empty($resultados)): ?>

    <p><strong><?= count($resultados) ?> resultado(s)</strong>
    <?php if ($busca !== ""): ?>
        para "<?= htmlspecialchars($busca) ?>"
    <?php endif; ?>
    </p>

    <?php foreach ($resultados as $filme): ?>
        <div class="filme"><?= $filme ?></div>
    <?php endforeach; ?>

<?php else: ?>

    <p>Nenhum filme encontrado.</p>

<?php endif; ?>

</div>

</body>
</html>