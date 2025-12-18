<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batalla</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            text-align: center;
            font-family: Arial;
        }

        .title {
            background: #f2f2f2;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .container {
            display: flex;
            justify-content: space-evenly;
        }

        .card {
            background: #f2f2f2;
            padding: 1rem;
            width: 40%;
            display: flex;
            flex-direction: column;
            gap: .5rem;
        }

        .round-box {
            margin: 1rem auto;
            padding: 1rem;
            width: 70%;
            background: #fafafa;
            border: 1px solid #ddd;
            border-radius: .5rem;
        }

        .final-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 2rem;
            padding: 1rem;
            background: #f2f2f2;
        }

        .final-container div {
            width: 33%;
        }
    </style>
</head>

<body>

    <?php
    // Verificamos que los datos del formulario existan
    if (isset($_POST['fighter1'], $_POST['weapon1'], $_POST['fighter2'], $_POST['weapon2'], $_POST['rounds'])) {

        $fighter1 = htmlspecialchars($_POST['fighter1']);
        $weapon1 = htmlspecialchars($_POST['weapon1']);

        $fighter2 = htmlspecialchars($_POST['fighter2']);
        $weapon2 = htmlspecialchars($_POST['weapon2']);

        $rounds = (int) $_POST['rounds'];
        if ($rounds < 1) $rounds = 1;
        if ($rounds > 10) $rounds = 10;

        $winsP1 = 0;
        $winsP2 = 0;
        $draws = 0;

        echo "<h1>Resultados de la batalla</h1>";
        echo "<div class='round-box'>";

        for ($i = 1; $i <= $rounds; $i++) {
            $valor1 = ($weapon1 === 'sarten') ? random_int(1, 8) : random_int(1, 4) + random_int(1, 4);
            $valor2 = ($weapon2 === 'sarten') ? random_int(1, 8) : random_int(1, 4) + random_int(1, 4);

            echo "<h3>Ronda $i</h3>";
            echo "<p>$fighter1 sacó: $valor1</p>";
            echo "<p>$fighter2 sacó: $valor2</p>";

            echo "<p><strong>Ganador de la ronda: ";
            if ($valor1 > $valor2) {
                $winsP1++;
                echo "$fighter1";
            } elseif ($valor2 > $valor1) {
                $winsP2++;
                echo "$fighter2";
            } else {
                $draws++;
                echo "Empate";
            }
            echo "</strong></p>";
        }

        echo "</div>";

        echo "<h1>Resultados finales</h1>";
        echo "<p>$fighter1 ganó $winsP1 rondas</p>";
        echo "<p>$fighter2 ganó $winsP2 rondas</p>";
        echo "<p>Empates: $draws</p>";

        echo "<h2>Ganador final:</h2>";
        if ($winsP1 > $winsP2) {
            echo "<h3>Ha ganado $fighter1</h3>";
        } elseif ($winsP2 > $winsP1) {
            echo "<h3>Ha ganado $fighter2</h3>";
        } else {
            echo "<h3>Empate</h3>";
        }

        echo "<div class='final-container'>
            <div style='text-align:center;'><h3>Victorias $fighter1: $winsP1</h3></div>
            <div style='text-align:center;'><h3>Rondas empatadas: $draws</h3></div>
            <div style='text-align:center;'><h3>Victorias $fighter2: $winsP2</h3></div>
        </div>";
    }
    ?>

    <h1 class="title">Batalla</h1>

    <form method="post">
        <div class="container">
            <div class="card">
                <h2>Jugador 1</h2>
                <label>Luchador:</label>
                <select name="fighter1">
                    <option value="doraemon">Doraemon</option>
                    <option value="nobita">Nobita</option>
                </select>

                <label>Objeto:</label>
                <select name="weapon1">
                    <option value="sarten">Sartén 1d8</option>
                    <option value="dorayaki">Dorayaki 2d4</option>
                </select>
            </div>

            <div class="card">
                <h2>Jugador 2</h2>
                <label>Luchador:</label>
                <select name="fighter2">
                    <option value="doraemon">Doraemon</option>
                    <option value="nobita">Nobita</option>
                </select>

                <label>Objeto:</label>
                <select name="weapon2">
                    <option value="sarten">Sartén 1d8</option>
                    <option value="dorayaki">Dorayaki 2d4</option>
                </select>
            </div>
        </div>

        <div style="margin-top:1rem;">
            <label>Rondas (1-10):</label>
            <input min="1" max="10" type="number" name="rounds" style="width:120px;">
            <br><br>
            <input type="submit" value="¡Luchar!"
                style="color: white; background-color: #46ceff; padding: 0.25rem; border: 0px; margin-top: 1rem; cursor: pointer; border-radius: 1rem; width: 85%; margin-bottom: 1rem;">
        </div>
    </form>

</body>

</html>