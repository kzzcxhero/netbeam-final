<?php
session_start();
include("conexion.php");

// ⭐️ 1. DEFINICIÓN DE CREDENCIALES FIJAS ⭐️
// ESTAS CREDENCIALES TIENEN PRIORIDAD SOBRE LA BASE DE DATOS.
define('ADMIN_EMAIL_FIJO', 'admin@netbeam.com');
define('ADMIN_PASSWORD_FIJO', 'superadmin123');
// ------------------------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ⭐️ CORRECCIÓN: Usamos 'username' en lugar de 'correo' para evitar autocompletado del navegador ⭐️
    $email = trim($_POST['username']); 
    $password = trim($_POST['password']);

    // ⭐️ 2. VERIFICACIÓN PRIORITARIA DEL USUARIO FIJO ⭐️
    if ($email === ADMIN_EMAIL_FIJO && $password === ADMIN_PASSWORD_FIJO) {
        
        // Login Exitoso con Usuario Fijo
        $_SESSION['usuario_id'] = 9999; 
        $_SESSION['usuario_nombre'] = 'Administrador Fijo';
        $_SESSION['usuario_rol'] = 'admin'; 
        
        header("Location: admin/admin.php");
        exit();
    }
    // ----------------------------------------------------

    // ⭐️ 3. LÓGICA DE VERIFICACIÓN DE BASE DE DATOS ⭐️
    
    $sql = "SELECT id, nombre, email, password, rol FROM usuarios WHERE email = ?";
    
    if (!isset($conn) || !$conn) {
        $error = "Error de conexión a la base de datos. (Revisa conexion.php)";
        goto end_logic;
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $usuario = $result->fetch_assoc();
        
        $login_exitoso = false;
        
        // Verificar con password_hash
        if (password_verify($password, $usuario['password'])) {
            $login_exitoso = true;
        } 
        // Verificar como texto plano (solo para desarrollo)
        else if ($password === $usuario['password']) {
            $login_exitoso = true;
        }
        // Manejar contraseñas con formato incorrecto (como las que tienen $$)
        else if (substr($usuario['password'], 0, 2) === '$$') {
            $password_corregida = substr($usuario['password'], 1);
            if (password_verify($password, $password_corregida)) {
                $login_exitoso = true;
            }
        }
        
        if ($login_exitoso) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_rol'] = $usuario['rol'];
            
            if ($usuario['rol'] === 'admin') {
                header("Location: admin/admin.php");
            } else {
                header("Location: home.php");
            }
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
    
    $stmt->close();
}
end_logic:
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="./css/cuenta.css" />
    <link rel="shortcut icon" type="image/jpg" href="img/image.png" />
</head>
<body>
    <div class="contenido">
        <nav>
            <img class="logo" src="./img/image2.png" alt="netbeamLogo" />
        </nav>
        <div class="caja">
            <h2>Iniciar sesión</h2>

            <?php if (isset($error)): ?>
                <div class="error" style="color: red; margin-bottom: 15px;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="form" autocomplete="off">
                <input
                    type="search" /* Cambiado de 'text' a 'search' para confundir al navegador */
                    name="username" /* Cambiado de 'correo' a 'username' */
                    placeholder="Correo electrónico o número de teléfono"
                    required
                    
                    autocomplete="off" /* Refuerzo en el campo */
                    value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                />
                <input 
                    type="password" 
                    name="password" 
                    placeholder="Contraseña" 
                    required 
                    
                    autocomplete="off" /* Refuerzo en el campo */
                    value="" 
                />
                <button type="submit">Iniciar sesión</button>
            </form>
            <div class="subscripcion">
                <p>¿Todavía sin Netbeam? 
                    <a href="registro.php"><span>Registrate ya.</span></a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>