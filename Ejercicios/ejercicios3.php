<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    if (isset($_GET['num1']) && (isset($_GET['num2']))) {
        $number1 = (float)($_GET['num1']);
        $number2 = (float)($_GET['num2']);
        if ($number2 > 20) {
            echo "<p> El número ha de ser menor que 20";
        } else {
            echo "<p> Lista de menor a mayor";

            for ($i = $number1; $i <= $number2; $i++) {
                echo " <ul> <li style='color: blue; font-size: 12px'> $i </li> </ul>";
            }
            echo "</ul>";
            echo "<p> Lista de mayor a menor";

            for ($b = $number2; $b >= $number1; $b--) {
                echo " <ul> <li style='color: red; font-size: 12px'> $b </li> </ul>";
            }
        }
    }
    ?>

    <h2> Introduce numeros Entre 0 y 20 </h2>
    <form method="get">
        Numero 1: <input type="text" name="num1">
        Numero 2: <input type="text" name="num2">
        <input type="submit" value="Enviar">
    </form>
</body>

</html>