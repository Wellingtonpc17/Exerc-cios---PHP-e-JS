<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operações Matemáticas</title>
</head>

<body>
    <?php
    $num1 = 5;
    $num2 = 2;

    $soma = $num1 + $num2;
    $subtracao = $num1 - $num2;
    $multiplicacao = $num1 * $num2;
    $divisao = $num1 / $num2;
    $resto = $num1 % $num2;

    echo "A soma é igual a " . $soma . "<br>";
    echo "A subtração é igual a " . $subtracao . "<br>";
    echo "A multiplicação é igual a " . $multiplicacao . "<br>";
    echo "A divisão é igual a " . $divisao . "<br>";
    echo "O resto é igual a " . $resto;

    ?>
</body>

</html>