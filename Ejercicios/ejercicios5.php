<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicios 5</title>
</head>

<body>

    <?php
    if (isset($_GET['num1']) && (isset($_GET['num2'])) && isset($_GET["name"])) {
        $name = htmlspecialchars($_GET['name']);
        $num1 = ($_GET['num1']);
        $num2 = ($_GET['num2']);


        echo "Welcome $name !" . "<br>";

        echo "$num1 is " . ($num1 % 2 == 0 ? "even" : "odd") .  " and $num2 is " . ($num2 % 2 == 0 ? "even" : "odd") . ".";

        for ($i = $num1; $i <= $num2; $i++) {
            if ($i % 2 == 0) {
                echo "<div><p style='color: green'>$i</p></div>";
            } else {
                echo "<div><p style='color: yellow'>$i</p></div>";
            }
        }
    }


    ?>

    <div>
        <h3> Datos Personales</h3>
        <form method="get">
            Nombre <br>
            <input type="text" name="name" /> <br>
            Numero 1 <input type="text" name="num1" /> <br>
            Numero 2 <input type="text" name="num2" /> <br>
            <input type="submit" />

        </form>
    </div>
</body>

</html>