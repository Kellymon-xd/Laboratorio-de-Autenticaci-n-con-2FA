<?php

require_once "../clases/setting.inc.php";

try {
    $pdo = new PDO(
        "mysql:host=$sql_host;dbname=$sql_name;charset=utf8mb4",
        $sql_user,
        $sql_pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $nombre = "Administrador";
    $usuario = "admin";
    $passwordPlano = "123456";

    $verificar = $pdo->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    $verificar->execute([$usuario]);

    if ($verificar->fetch()) {
        echo "El usuario '$usuario' ya existe.";
        exit;
    }

    $hashMagic = password_hash($passwordPlano, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "INSERT INTO usuarios (nombre, usuario, hashMagic) VALUES (?, ?, ?)"
    );

    $stmt->execute([$nombre, $usuario, $hashMagic]);

    echo "Usuario creado correctamente.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>