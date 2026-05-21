<!DOCTYPE html>
<html lang="en pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 2</title>
</head>
<body>
    <h1>Questão 2</h1>

</body>
</html>
<?php
$num1 = 10;
$num2 = 5;

echo "Soma: " . ($num1 + $num2) . "\n";
echo "Subtração: " . ($num1 - $num2) . "\n";
echo "Multiplicação: " . ($num1 * $num2) . "\n";

if ($num2 != 0) {
    echo "Divisão: " . ($num1 / $num2) . "\n";
} else {
    echo "Divisão: impossível (divisão por zero)\n";
}
?>