<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversão de Temperatura</title>
</head>

<body>
    <?php
    $celsius = 25;

    $fahrenheit = (($celsius * 9) / 5) + 32;

    echo $celsius . " celsius é igual a " . $fahrenheit . " fahrenheit";

    ?>
</body>

</html>