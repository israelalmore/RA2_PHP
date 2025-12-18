<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    if (isset($_GET['number1']) && (isset($_GET['number2']))) {

        $number1 = (float)($_GET['number1']);
        $number2 = (float)($_GET['number2']);
        if ($number1 == $number2) {
            echo "<p> El numero $number1 es igual al $number2 </p>";
        } else if ($number1 > $number2) {
            echo "<p> El numero $number1 es mayor que $number2 </p>";
        } else if ($number1 < $number2) {
            echo "<p> El numero $number2 es mayor que $number1 </p>";
        }
    }

    ?>

    <h2> Introduce numeros</h2>
    <form method="get">
        Numero 1: <input type="text" name="number1">
        Numero 2: <input type="text" name="number2">
        <input type="submit" value="Enviar">
    </form>
</body>

</html>