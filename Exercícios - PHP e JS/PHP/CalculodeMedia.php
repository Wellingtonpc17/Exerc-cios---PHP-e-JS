<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cálculo de Média</title>
</head>

<body>
    <?php
    $num1 = 7;
    $num2 = 6;
    $num3 = 8;

    $media = ($num1 + $num2 + $num3) / 3;

    if ($media >= 7) {
        echo "Aluno aprovado com média " . $media;
    } else {
        echo "Aluno reprovado com média " . $media;

    }

    ?>
</body>

</html>