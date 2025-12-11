<?php
session_start();
require_once "includes/functions.php";
$conn = conectarBaseDatos();

$errores = [];

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("ID inválido");
}

$id = intval($_GET["id"]);

$stmt = $conn->prepare("SELECT * FROM contacto WHERE contacto_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$contacto = $stmt->get_result()->fetch_assoc();

if (!$contacto) {
    die("Contacto no encontrado");
}

$nombre = $contacto['nombre'];
$telefono = $contacto['telefono'];
$email = $contacto['email'];
$direccion = $contacto['direccion'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"]);
    $telefono = trim($_POST["telefono"]);
    $email = trim($_POST["email"]);
    $direccion = trim($_POST["direccion"]);

    if ($nombre === "") $errores['nombre'] = "El nombre es obligatorio.";
    if ($telefono === "") $errores['telefono'] = "El teléfono es obligatorio.";
    if ($email === "") $errores['email'] = "El email es obligatorio.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores['email'] = "El email no es válido.";

    if (empty($errores)) {
        $sql = "UPDATE contacto SET nombre=?, telefono=?, email=?, direccion=? WHERE contacto_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nombre, $telefono, $email, $direccion, $id);
        $stmt->execute();

        $_SESSION['msg'] = "Contacto actualizado correctamente";
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar contacto</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <div class="logo">Tu Agenda Corporativa</div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="agregar.php">Nuevo contacto</a>
            <button id="modoOscuroToggle" class="modo-oscuro-btn">🌙</button>
        </nav>
    </header>

    <div class="container">

        <h1>Editar contacto</h1>

        <form method="POST">

            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>">
            <?php if (isset($errores['nombre'])): ?>
                <div class="error-campo"><?php echo $errores['nombre']; ?></div>
            <?php endif; ?>

            <br><br>

            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?php echo htmlspecialchars($telefono); ?>">
            <?php if (isset($errores['telefono'])): ?>
                <div class="error-campo"><?php echo $errores['telefono']; ?></div>
            <?php endif; ?>

            <br><br>

            <label>Email:</label>
            <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <?php if (isset($errores['email'])): ?>
                <div class="error-campo"><?php echo $errores['email']; ?></div>
            <?php endif; ?>

            <br><br>

            <label>Dirección:</label>
            <textarea name="direccion"><?php echo htmlspecialchars($direccion); ?></textarea>
            <?php if (isset($errores['direccion'])): ?>
                <div class="error-campo"><?php echo $errores['direccion']; ?></div>
            <?php endif; ?>

            <br><br>

            <button type="submit" class="btn-accion">Actualizar</button>

        </form>

    </div>

    <footer>
        <p>© <?php echo date("Y"); ?> Tu Agenda Corporativa — Todos los derechos reservados</p>
    </footer>

    <script src="app.js"></script>
</body>

</html>