<?php

session_start();

require_once "clases/setting.inc.php";
require_once "vendor/autoload.php";

use Sonata\GoogleAuthenticator\GoogleAuthenticator;

if (
    !isset($_SESSION["Usuario"]) ||
    !isset($_SESSION["autenticado"]) ||
    $_SESSION["autenticado"] !== "PENDIENTE_2FA"
) {
    header("Location: login.php");
    exit;
}

try {
    $pdo = new PDO(
        "mysql:host=$sql_host;dbname=$sql_name;charset=utf8mb4",
        $sql_user,
        $sql_pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $usuarioSesion = $_SESSION["Usuario"];

    $stmt = $pdo->prepare("SELECT id, nombre, usuario, secret_2fa FROM usuarios WHERE usuario = ?");
    $stmt->execute([$usuarioSesion]);
    $datosUsuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$datosUsuario) {
        echo "Usuario no encontrado.";
        exit;
    }

    $g = new GoogleAuthenticator();

    if (empty($datosUsuario["secret_2fa"])) {
        $secret = $g->generateSecret();

        $update = $pdo->prepare("UPDATE usuarios SET secret_2fa = ? WHERE id = ?");
        $update->execute([$secret, $datosUsuario["id"]]);
    } else {
        $secret = $datosUsuario["secret_2fa"];
    }

    $correo = $datosUsuario["usuario"];
    $app = "CompanyInfo";

    // URL compatible con Google Authenticator
    $otpauth = "otpauth://totp/" . rawurlencode($app . ":" . $correo)
        . "?secret=" . rawurlencode($secret)
        . "&issuer=" . rawurlencode($app)
        . "&algorithm=SHA1"
        . "&digits=6"
        . "&period=30";

    // QR más grande y con margen para que el celular lo lea mejor
    $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&margin=10&data=" . rawurlencode($otpauth);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Activar 2FA</title>

    <link rel="shortcut icon" href="patria/5564844.png">
    <link rel="stylesheet" href="css/cmxform.css" type="text/css">
    <link rel="stylesheet" href="Estilos/Techmania.css" type="text/css">
    <link rel="stylesheet" href="Estilos/general.css" type="text/css">

    <style>
        body {
            background: #f2f2f2;
            font-family: Arial, Helvetica, sans-serif;
        }

        .contenedor-2fa {
            width: 420px;
            margin: 60px auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.18);
            text-align: center;
        }

        .contenedor-2fa h2 {
            margin-bottom: 10px;
            color: #333333;
        }

        .contenedor-2fa p {
            color: #555555;
            font-size: 14px;
        }

        .qr-box {
            margin: 20px auto;
            padding: 12px;
            background: #ffffff;
            border: 1px solid #dddddd;
            display: inline-block;
        }

        .qr-box img {
            display: block;
        }

        .clave-secreta {
            margin: 15px 0;
            padding: 10px;
            background: #f7f7f7;
            border: 1px dashed #999999;
            font-size: 13px;
            word-break: break-all;
        }

        .campo-codigo {
            width: 180px;
            padding: 8px;
            text-align: center;
            font-size: 18px;
            letter-spacing: 4px;
            border: 1px solid #999999;
            border-radius: 6px;
        }

        .boton {
            margin-top: 15px;
            padding: 9px 22px;
            border: none;
            border-radius: 6px;
            background: #2b6cb0;
            color: #ffffff;
            cursor: pointer;
            font-weight: bold;
        }

        .boton:hover {
            background: #1f4f82;
        }

        .volver {
            display: inline-block;
            margin-top: 18px;
            color: #2b6cb0;
            text-decoration: none;
        }

        .volver:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="contenedor-2fa">

    <h2>Autenticación de dos factores</h2>

    <p>Escanea este código QR con Google Authenticator.</p>

    <div class="qr-box">
        <img src="<?php echo htmlspecialchars($qr_url); ?>" alt="Código QR 2FA" width="260" height="260">
    </div>

    <div class="clave-secreta">
        <strong>Clave secreta:</strong><br>
        <?php echo htmlspecialchars($secret); ?>
    </div>

    <form method="POST" action="verificar_2fa.php">
        <label for="codigo_2fa">Código de Google Authenticator</label><br><br>

        <input 
            class="campo-codigo"
            id="codigo_2fa"
            type="text"
            name="codigo_2fa"
            maxlength="6"
            required
            autocomplete="off"
            inputmode="numeric"
            pattern="[0-9]{6}"
        >

        <br>

        <button class="boton" type="submit">Verificar código</button>
    </form>

    <a class="volver" href="salir.php">Cancelar y volver al login</a>

</div>

</body>
</html>