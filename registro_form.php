<?php
session_start();
$error = $_GET['error'] ?? '';
$old_nombre = $_GET['nombre'] ?? '';
$old_apellido = $_GET['apellido'] ?? '';
$old_usuario = $_GET['usuario'] ?? '';
$old_sexo = $_GET['sexo'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>

    <link rel="shortcut icon" href="patria/5564844.png">
    <link rel="stylesheet" href="css/cmxform.css" type="text/css">
    <link rel="stylesheet" href="Estilos/Techmania.css" type="text/css">
    <link rel="stylesheet" href="Estilos/general.css" type="text/css">

    <style>
        body {
            background: #f2f2f2;
            font-family: Arial, Helvetica, sans-serif;
        }

        .registro-box {
            width: 460px;
            margin: 50px auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.18);
        }

        .registro-box h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333333;
        }

        .registro-box label {
            font-weight: bold;
            color: #333333;
        }

        .registro-box input,
        .registro-box select {
            width: 100%;
            padding: 9px;
            margin: 6px 0 14px 0;
            border: 1px solid #999999;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .boton {
            background: #2b6cb0;
            color: #ffffff;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .boton:hover {
            background: #1f4f82;
        }

        .volver {
            display: block;
            text-align: center;
            margin-top: 14px;
            color: #2b6cb0;
            text-decoration: none;
        }

        .volver:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="registro-box">
    <h2>Registro de Usuario</h2>

    <?php if ($error): ?>
        <div id="errorBox" style="background:#ffe6e6;color:#b30000;padding:10px;border-radius:6px;margin-bottom:12px;"><?php echo htmlspecialchars($error); ?></div>
    <?php else: ?>
        <div id="errorBox" style="display:none;background:#ffe6e6;color:#b30000;padding:10px;border-radius:6px;margin-bottom:12px;"></div>
    <?php endif; ?>

    <form id="registroForm" method="POST" action="procesar_registro.php">
        <label>Nombre:</label>
        <input type="text" id="nombre" name="nombre" required value="<?php echo htmlspecialchars($old_nombre); ?>">

        <label>Apellido:</label>
        <input type="text" id="apellido" name="apellido" required value="<?php echo htmlspecialchars($old_apellido); ?>">

        <label>Correo electrónico:</label>
        <input type="email" name="usuario" required value="<?php echo htmlspecialchars($old_usuario); ?>">

        <label>Sexo:</label>
        <select name="sexo" required>
            <option value="">Seleccione</option>
            <option value="M" <?php echo $old_sexo === 'M' ? 'selected' : ''; ?>>Masculino</option>
            <option value="F" <?php echo $old_sexo === 'F' ? 'selected' : ''; ?>>Femenino</option>
        </select>

        <label>Contraseña:</label>
        <input type="password" id="contrasena" name="contrasena" required>

        <label>Confirmar Contraseña:</label>
        <input type="password" id="contrasena_confirm" name="contrasena_confirm" required>

        <input class="boton" type="submit" value="Registrarse">
    </form>

    <a class="volver" href="login.php">Volver al login</a>
</div>

</body>

<script>
function capitalizeFirst(str) {
    if (!str) return '';
    str = str.trim();
    return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
}

var nombreInput = document.getElementById('nombre');
var apellidoInput = document.getElementById('apellido');
var box = document.getElementById('errorBox');

if (nombreInput) {
    nombreInput.addEventListener('blur', function() {
        this.value = capitalizeFirst(this.value);
    });
}
if (apellidoInput) {
    apellidoInput.addEventListener('blur', function() {
        this.value = capitalizeFirst(this.value);
    });
}

document.getElementById('registroForm').addEventListener('submit', function(e) {
    // Apply capitalization before submit
    if (nombreInput) { nombreInput.value = capitalizeFirst(nombreInput.value); }
    if (apellidoInput) { apellidoInput.value = capitalizeFirst(apellidoInput.value); }

    var p = document.getElementById('contrasena').value;
    var pc = document.getElementById('contrasena_confirm').value;
    if (p !== pc) {
        e.preventDefault();
        if (box) {
            box.style.display = 'block';
            box.textContent = 'Las contraseñas no coinciden.';
        }
        return false;
    }
    if (box) { box.style.display = 'none'; }
});
</script>
</html>