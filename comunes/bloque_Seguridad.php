<?php
// bloque de seguridad
session_start();

// Comprueba que el usuario está autenticado y que pasó el 2FA
if (
    !isset($_SESSION['autenticado']) ||
    $_SESSION['autenticado'] != "SI" ||
    !isset($_SESSION['2fa_verificado']) ||
    $_SESSION['2fa_verificado'] !== true
) {
    unset($_SESSION['Usuario']);
    unset($_SESSION['2fa_verificado']);
    unset($_SESSION['autenticado']);

    session_destroy();

    header("Location: ../login.php");
    exit();
}

function nvl(&$var, $default = "") {
    return isset($var) ? $var : $default;
}
?>