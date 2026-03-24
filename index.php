<?php
session_start();

$usuarios_validos = [
    "admin" => ["password" => "1234", "rol" => "admin"],
    "pepe"  => ["password" => "5678", "rol" => "user"]
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    if (isset($usuarios_validos[$user]) && $usuarios_validos[$user]['password'] === $pass) {
        $_SESSION['usuario'] = $user;
        $_SESSION['rol'] = $usuarios_validos[$user]['rol'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Credenciales incorrectas.";
    }
}
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Login</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Usuario" required><br>
        <input type="password" name="password" placeholder="Contraseña" required><br>
        <button type="submit">Entrar</button>
    </form>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
</body>
</html>
