<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comparação == vs ===</title>
</head>

<body>
    <?php
    $a = 10;
    $b = "10";

    var_dump($a == $b);
    var_dump($a === $b);

    ?>
</body>

</html>