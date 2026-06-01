<?php

session_start();

require_once "clases/setting.inc.php";
require_once "vendor/autoload.php";

use Sonata\GoogleAuthenticator\GoogleAuthenticator;

if (!isset($_SESSION["Usuario"]) || $_SESSION["autenticado"] !== "PENDIENTE_2FA") {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: activar_2fa.php");
    exit;
}

$codigoUsuario = trim($_POST["codigo_2fa"] ?? "");

try {
    $pdo = new PDO(
        "mysql:host=$sql_host;dbname=$sql_name;charset=utf8mb4",
        $sql_user,
        $sql_pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $usuarioSesion = $_SESSION["Usuario"];

    $stmt = $pdo->prepare("SELECT secret_2fa FROM usuarios WHERE usuario = ?");
    $stmt->execute([$usuarioSesion]);
    $datosUsuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$datosUsuario || empty($datosUsuario["secret_2fa"])) {
        echo "No tienes 2FA configurado.";
        exit;
    }

    $g = new GoogleAuthenticator();

    if ($g->checkCode($datosUsuario["secret_2fa"], $codigoUsuario)) {

        // Ahora sí tiene acceso completo
        $_SESSION["autenticado"] = "SI";
        $_SESSION["2fa_verificado"] = true;

        header("Location: formularios/PanelControl.php");
        exit;

    } else {

        if ($g->checkCode($datosUsuario["secret_2fa"], $codigoUsuario)) {

    $_SESSION["autenticado"] = "SI";
    $_SESSION["2fa_verificado"] = true;

    header("Location: formularios/PanelControl.php");
    exit;

} else {

    echo '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Código incorrecto</title>

        <link rel="shortcut icon" href="patria/5564844.png">
        <link rel="stylesheet" href="css/cmxform.css" type="text/css">
        <link rel="stylesheet" href="Estilos/Techmania.css" type="text/css">
        <link rel="stylesheet" href="Estilos/general.css" type="text/css">

        <style>
            body {
                background: #f2f2f2;
                font-family: Arial, Helvetica, sans-serif;
            }

            .mensaje-2fa {
                width: 420px;
                margin: 80px auto;
                background: #ffffff;
                border-radius: 12px;
                padding: 30px;
                box-shadow: 0 4px 18px rgba(0,0,0,0.18);
                text-align: center;
            }

            .mensaje-2fa h2 {
                color: #b00020;
                margin-bottom: 12px;
            }

            .mensaje-2fa p {
                color: #555555;
                font-size: 15px;
            }

            .boton-volver {
                display: inline-block;
                margin-top: 18px;
                padding: 10px 22px;
                background: #2b6cb0;
                color: #ffffff;
                border-radius: 6px;
                text-decoration: none;
                font-weight: bold;
            }

            .boton-volver:hover {
                background: #1f4f82;
            }
        </style>
    </head>
    <body>

    <div class="mensaje-2fa">
        <h2>Código 2FA incorrecto</h2>
        <p>El código ingresado no es válido o ya expiró.</p>

        <a class="boton-volver" href="activar_2fa.php">Intentar nuevamente</a>
    </div>

    </body>
    </html>
    ';
}
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>