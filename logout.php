<?php
// Inicia la sesión para poder acceder a las variables de sesión
session_start();

// 1. Opcional: Establece una bandera de éxito para el login.php si la necesitas para un mensaje
// $_SESSION['logout_success'] = true;

// 2. Elimina todas las variables de sesión
session_unset();

// 3. Destruye la sesión
session_destroy();

// 4. Destruye la cookie de sesión del navegador (recomendado para limpieza completa)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 5. Redirige a login.php, asegurando una nueva solicitud GET (refresco limpio)
header("Location: login.php");
exit();
?>