<?php
session_start();
require_once "includes/functions.php";
$conn = conectarBaseDatos();

// Buscar término (si viene por GET)
$q = isset($_GET['q']) ? trim($_GET['q']) : "";

// Consulta según haya búsqueda o no
if ($q !== "") {
    $stmt = $conn->prepare(
        "SELECT * 
         FROM contacto 
         WHERE nombre LIKE ? 
            OR telefono LIKE ? 
            OR email LIKE ?
         ORDER BY contacto_id DESC"
    );
    $like = "%$q%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $sql = "SELECT * FROM contacto ORDER BY contacto_id DESC";
    $resultado = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Contactos</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <div class="logo">Agenda Corporativa</div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="agregar.php">Nuevo contacto</a>
            <button id="modoOscuroToggle" class="modo-oscuro-btn">🌙</button>
        </nav>
    </header>

    <div class="container">

        <h1>Agenda de Contactos</h1>

        <?php if (isset($_SESSION['msg'])): ?>
            <div class="mensaje-exito">
                <?php
                echo htmlspecialchars($_SESSION['msg']);
                unset($_SESSION['msg']);
                ?>
            </div>
        <?php endif; ?>

        <div class="acciones-superiores">

            <form method="GET" class="buscador">
                <input type="text" name="q" placeholder="Buscar contacto..." value="<?php echo htmlspecialchars($q); ?>">
                <button type="submit" class="btn-lupa">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" />
                        <line x1="16.65" y1="16.65" x2="22" y2="22" stroke="currentColor" stroke-width="2" />
                    </svg>
                </button>

            </form>

            <a href="agregar.php" class="btn-agregar">➕ Agregar contacto</a>

        </div>


        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Dirección</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($fila = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($fila['telefono']); ?></td>
                            <td><?php echo htmlspecialchars($fila['email']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($fila['direccion'])); ?></td>
                            <td>
                                <a class="btn-editar" href="editar.php?id=<?php echo $fila['contacto_id']; ?>">✏️</a>
                                <a class="btn-eliminar"
                                    href="eliminar.php?id=<?php echo $fila['contacto_id']; ?>"
                                    onclick="return confirm('¿Seguro que deseas eliminar este contacto?');">🗑️</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>
        </div>

    </div>

    <!-- Botón flotante estilo app móvil -->
    <a href="agregar.php" class="btn-flotante">+</a>

    <footer>
        <p>© <?php echo date("Y"); ?> Tu Agenda Corporativa — Todos los derechos reservados</p>
    </footer>

    <script src="app.js"></script>
</body>

</html>