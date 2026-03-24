<?php
session_start();

// Control de seguridad: si no hay sesión iniciada, al login.
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Panel de Gestión</title>
</head>
<body>
    <h1>Bienvenido, <?php echo $_SESSION['usuario']; ?></h1>
    <hr>

    <?php 
    // LÓGICA DE PERMISOS: Solo el admin ve el mensaje de confirmación
    if ($_SESSION['rol'] === 'admin') {
        echo "<div style='color: green; font-weight: bold; margin-bottom: 20px;'>
                ✅ Tienes permisos de administrador para gestionar la web.
              </div>";
    }
    ?>

    <section style="border: 1px solid #ccc; padding: 15px; width: 300px;">
        <h3>Formulario de Introducción de Datos</h3>
        <form action="#" method="POST">
            <label>Nombre del ítem:</label><br>
            <input type="text" name="item" required><br><br>
            
            <label>Categoría:</label><br>
            <select name="categoria">
                <option value="web">Web</option>
                <option value="servidor">Servidor</option>
            </select><br><br>
            
            <button type="submit">Enviar Datos</button>
        </form>
    </section>

    <br>
    <a href="logout.php">Cerrar Sesión</a>
</body>
</html>
