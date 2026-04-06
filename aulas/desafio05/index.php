<?php
function calcularTotal($a, $b, $c) {
    $precoA = 50;
    $precoB = 80;
    $precoC = 120;

    return ($a * $precoA) + ($b * $precoB) + ($c * $precoC);
}

function calcularFrete($total) {
    return ($total >= 200) ? 0 : 20;
}

$total = 0;
$frete = 0;
$totalFinal = 0;

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $a = $_GET["a"] ?? 0;
    $b = $_GET["b"] ?? 0;
    $c = $_GET["c"] ?? 0;

    $total = calcularTotal($a, $b, $c);
    $frete = calcularFrete($total);
    $totalFinal = $total + $frete;
}
?>

<form method="get">
    Produto A (R$50): <input type="number" name="a"><br>
    Produto B (R$80): <input type="number" name="b"><br>
    Produto C (R$120): <input type="number" name="c"><br>
    <button>Calcular</button>
</form>

<?php if ($total > 0): ?>
    <p>Total: R$ <?= number_format($total, 2, ",", ".") ?></p>
    <p>Frete: R$ <?= number_format($frete, 2, ",", ".") ?></p>
    <p><strong>Total Final: R$ <?= number_format($totalFinal, 2, ",", ".") ?></strong></p>
<?php endif; ?>