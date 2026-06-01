<?php

require_once "clases/setting.inc.php";
require_once "clases/SanitizarEntrada.php";

class RegistroForm
{
    private $pdo;
    private $data = [];

    public function __construct()
    {
        global $sql_host, $sql_name, $sql_user, $sql_pass;
        $this->pdo = new PDO("mysql:host=$sql_host;dbname=$sql_name;charset=utf8mb4", $sql_user, $sql_pass);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function handle()
    {
        $this->gatherInput();
        $this->normalizeNames();
        $this->validateRequired();
        $this->validateEmail();
        $this->validateSexo();
        $this->validatePasswordsMatch();
        $this->ensureUserNotExists();
        $this->createUser();
        self::mostrarMensaje("Registro exitoso", "El usuario fue registrado correctamente. Ahora puedes iniciar sesión.", "login.php", "Ir al login");
    }

    private function gatherInput()
    {
        $this->data['nombre'] = SanitizarEntrada::limpiarNombre($_POST['nombre'] ?? '');
        $this->data['apellido'] = SanitizarEntrada::limpiarNombre($_POST['apellido'] ?? '');
        $this->data['usuario'] = SanitizarEntrada::limpiarEmail($_POST['usuario'] ?? '');
        $this->data['sexo'] = SanitizarEntrada::limpiarCadena($_POST['sexo'] ?? '');
        $this->data['contrasena'] = SanitizarEntrada::limpiarCadena($_POST['contrasena'] ?? '');
        $this->data['contrasena_confirm'] = SanitizarEntrada::limpiarCadena($_POST['contrasena_confirm'] ?? '');
    }

    private function normalizeNames()
    {
        if ($this->data['nombre'] !== '') {
            $this->data['nombre'] = mb_convert_case(mb_strtolower($this->data['nombre'], 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        }
        if ($this->data['apellido'] !== '') {
            $this->data['apellido'] = mb_convert_case(mb_strtolower($this->data['apellido'], 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        }
    }

    private function validateRequired()
    {
        if ($this->data['nombre'] === '' || $this->data['apellido'] === '' || $this->data['usuario'] === '' || $this->data['sexo'] === '' || $this->data['contrasena'] === '' || $this->data['contrasena_confirm'] === '') {
            $this->redirectWithError('Todos los campos son obligatorios.');
        }
    }

    private function validateEmail()
    {
        if (!filter_var($this->data['usuario'], FILTER_VALIDATE_EMAIL)) {
            $this->redirectWithError('Debe ingresar un correo electrónico válido.');
        }
    }

    private function validateSexo()
    {
        if ($this->data['sexo'] !== 'M' && $this->data['sexo'] !== 'F') {
            $this->redirectWithError('Debe seleccionar M o F.');
        }
    }

    private function validatePasswordsMatch()
    {
        if ($this->data['contrasena'] !== $this->data['contrasena_confirm']) {
            $this->redirectWithError('Las contraseñas ingresadas no coinciden.');
        }
    }

    private function ensureUserNotExists()
    {
        $verificar = $this->pdo->prepare('SELECT id FROM usuarios WHERE usuario = ?');
        $verificar->execute([$this->data['usuario']]);
        if ($verificar->fetch()) {
            $this->redirectWithError('Ya existe una cuenta registrada con ese correo.');
        }
    }

    private function createUser()
    {
        $hash = password_hash($this->data['contrasena'], PASSWORD_DEFAULT);
        $sql = 'INSERT INTO usuarios (nombre, apellido, usuario, sexo, hashMagic, secret_2fa) VALUES (?, ?, ?, ?, ?, NULL)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$this->data['nombre'], $this->data['apellido'], $this->data['usuario'], $this->data['sexo'], $hash]);
    }

    private function redirectWithError($message)
    {
        $params = ['error' => $message,
            'nombre' => $this->data['nombre'],
            'apellido' => $this->data['apellido'],
            'usuario' => $this->data['usuario'],
            'sexo' => $this->data['sexo'],
        ];
        header('Location: registro_form.php?' . http_build_query($params));
        exit;
    }

    public static function mostrarMensaje($titulo, $mensaje, $link, $textoLink)
    {
        echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>' . htmlspecialchars($titulo) . '</title>';
        echo '<link rel="shortcut icon" href="patria/5564844.png">';
        echo '<link rel="stylesheet" href="css/cmxform.css" type="text/css">';
        echo '<link rel="stylesheet" href="Estilos/Techmania.css" type="text/css">';
        echo '<link rel="stylesheet" href="Estilos/general.css" type="text/css">';
        echo '<style>body{background:#f2f2f2;font-family:Arial,Helvetica,sans-serif}.mensaje-box{width:430px;margin:80px auto;background:#fff;padding:30px;border-radius:12px;box-shadow:0 4px 18px rgba(0,0,0,0.18);text-align:center}.mensaje-box h2{color:#333;margin-bottom:12px}.mensaje-box p{color:#555;font-size:15px}.boton-link{display:inline-block;margin-top:18px;padding:10px 22px;background:#2b6cb0;color:#fff;border-radius:6px;text-decoration:none;font-weight:bold}.boton-link:hover{background:#1f4f82}</style>';
        echo '</head><body><div class="mensaje-box"><h2>' . htmlspecialchars($titulo) . '</h2><p>' . htmlspecialchars($mensaje) . '</p><a class="boton-link" href="' . htmlspecialchars($link) . '">' . htmlspecialchars($textoLink) . '</a></div></body></html>';
    }
}

try {
    $form = new RegistroForm();
    $form->handle();
} catch (PDOException $e) {
    RegistroForm::mostrarMensaje('Error', $e->getMessage(), 'registro_form.php', 'Volver');
}

?>