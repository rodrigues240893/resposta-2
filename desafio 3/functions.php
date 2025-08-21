<!-- functions.php -->
<?php
function calcularSoma($a, $b)
{
    return $a + $b;
}
?>

<!-- main.php -->
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Desafio com Include</title>
</head>

<body>
    <?php include 'functions.php'; ?>
    <h2>Desafio com Include</h2>
    <?php
    $num1 = 10;

    $num2 = 28;

    echo "<p>A soma de $num1 e $num2 é: " . calcularSoma($num1, $num2) . "</p>";
    ?>
</body>

</html>