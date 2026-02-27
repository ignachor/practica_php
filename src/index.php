<!doctype html>
<html lang ="es">
<head>
    <meta charset = "UTF-8">
    <title> Formulario </title>
    <link rel = "stylesheet" href = "styles.css">
</head>
<body>
    <h1> Alta Simple </h1>
    <form action = "procesar.php" method = "POST">
        <label> Nombre: </label>
        <input name = "nombre" required>

        <label> Edad: </label>
        <input name = "edad" type = "number" min = "0" required>

        <button type = "submit"> Enviar </button>
    </form>

<script src = "app.js"> </script>
</body>
</html>
