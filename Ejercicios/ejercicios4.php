<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicios 4</title>
</head>

<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $target_dir = "upload/";
        $target_file = $target_dir . basename($_FILES["fileName"]["name"]);
        $uploadOk = 1;

        $imageFileType = strtolower(pathinfo($target_file, flags: PATHINFO_EXTENSION));

        if (move_uploaded_file($_FILES["fileName"]["tmp_name"],  $target_file)) {
            echo "El archivo" . htmlspecialchars(basename($_FILES["fileName"]["name"])) . " ha sido subido.";
        } else {
            echo "Disculpe, ha habido un error subiendo tu archivo.";
        }
    }
    ?>



    <div>
        <p> Subir un Archivo </p>
        <form action="Ejercicios4.php" method="post" enctype="multipart/form-data">
            <input type="file" id="fileName" name="fileName">
            <input type="submit" id="enviar" value="Enviar Archivo">
        </form>
    </div>
</body>

</html>