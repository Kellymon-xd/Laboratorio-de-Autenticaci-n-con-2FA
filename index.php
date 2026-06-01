<?PHP
session_start();  

include ("clases/mysql.inc.php");	
$db = new mod_db();

include("clases/SanitizarEntrada.php");
include("comunes/loginfunciones.php");
include("clases/objLoginAdmin.php");

$tolog = false;

if (isset($_POST["tolog"])) {
    $tolog = $_POST["tolog"];
}

if (isset($tolog) && ($tolog == "true") && ($_SERVER['REQUEST_METHOD'] === 'POST')) {
             
    $Usuario = $_POST['usuario'];
    $ClaveKey = $_POST['contrasena'];

    echo "La dirección IP es " . $_SERVER['REMOTE_ADDR'];
    $ipRemoto = $_SERVER['REMOTE_ADDR'];

    $Logearme = new ValidacionLogin($Usuario, $ClaveKey, $ipRemoto, $db);
    
    if ($Logearme->logger()) {

        $Logearme->autenticar();

        if ($Logearme->getIntentoLogin()) {

            // Usuario y contraseña correctos, pero falta validar 2FA
            $_SESSION['autenticado'] = "PENDIENTE_2FA";
            $_SESSION['Usuario'] = $Logearme->getUsuario();
            $_SESSION['2fa_verificado'] = false;

            $Logearme->registrarIntentos();

            $tolog = false;

            // Segunda pantalla: Google Authenticator
            redireccionar("activar_2fa.php");

        } else {

            $Logearme->registrarIntentos();
            $_SESSION["emsg"] = 1;
            redireccionar("login.php");		
        }

    } else {

        $_SESSION["emsg"] = 1;
        redireccionar("login.php");
    }

} else {

    redireccionar("login.php");
}
?>