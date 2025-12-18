<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicios 6</title>
</head>

<body>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_FILES)) {
        $errors = [];

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== 0) {
            $errors[] = "No se ha seleccionado ningún archivo.";
        } else {
            $file = $_FILES['file'];
            $filename = $file['name'];
            $size = $file['size'] / 1024;
            $real_extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        }

        $expected_extension = $_POST['extension'] ?? "";

        if ($expected_extension === "") {
            $errors[] = "Debes seleccionar una extensión.";
        }

        if (empty($_POST["maxSize"]) || $_POST["maxSize"] <= 0) {
            $errors[] = "Debes indicar un tamaño máximo válido.";
        } else {
            $max_size = (int)$_POST["maxSize"];
        }

        if (isset($real_extension) && $real_extension !== strtolower($expected_extension)) {
            $errors[] = "La extensión del archivo ($real_extension) no coincide con la seleccionada ($expected_extension).";
        }

        if (isset($size, $max_size) && $size > $max_size) {
            $errors[] = "El archivo pesa $size KB y supera el máximo permitido ($max_size KB).";
        }

        if (count($errors) > 0) {
            echo "<h3>Errores:</h3>";
            foreach ($errors as $err) echo "<p>$err</p>";
        } else {
            if (!is_dir("uploads")) mkdir("uploads");
            move_uploaded_file($file["tmp_name"], "uploads/" . $filename);
            echo "<h3 style='color:green;'>Archivo subido correctamente.</h3>";
            echo "Guardado en: uploads/$filename";
        }
    }
    ?>

    <form action="Ejercicios6.php" method="POST" enctype="multipart/form-data">
        File: <input type="file" name="file"> <br><br>

        Extension:
        <select name="extension">
            <option value=""> select </option>
            <option value="jpg">Jpg</option>
            <option value="pdf">Pdf</option>
            <option value="png">Png</option>
        </select>
        <br> <br>
        MAX Size: <input type="number" name="maxSize" min="1">
        <input type="submit" value="UPLOAD">
    </form>

</body>

</html>