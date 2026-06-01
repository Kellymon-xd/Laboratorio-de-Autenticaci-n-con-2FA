<?php

try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=company_info;charset=utf8mb4",
        "company_user",
        "Company123*"
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT COUNT(*) AS total FROM usuarios");
    $fila = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "<h2>Conexión exitosa</h2>";
    echo "Usuario MySQL: company_user<br>";
    echo "Base de datos: company_info<br>";
    echo "Total usuarios: " . $fila["total"];

} catch (PDOException $e) {
    echo "<h2>Error de conexión</h2>";
    echo $e->getMessage();
}

?>