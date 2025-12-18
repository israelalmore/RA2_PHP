<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php

    if (isset($_GET['name'])) {
        $name = htmlspecialchars($_GET['name']);
        $surname = htmlspecialchars($_GET['surname']);
        echo "<h3> Nombre: $name <h3>";
        echo "<h3> Apellido: $surname <h3>";
    }
    ?>
    <h2>
        Datos personales
    </h2>

    <form method="get">
        Nombre: <br>
        <input type="text" name="name"> <br>
        Apellido: <br>
        <input type="text" name="surname"> <br>

        <input type="submit" name="Submit">
    </form>

</body>

</html>