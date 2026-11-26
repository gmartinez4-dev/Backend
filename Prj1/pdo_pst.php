
<?php
// Autor: [Nom Cognom]
// Connexio amb la base de dades mitjancant PDO.

try {

    // Creem la connexio amb MySQL
    $connexio = new PDO(
        'mysql:host=localhost;dbname=pt04_gerard_martinez;charset=utf8mb4',
        'root',
        ''
    );

    // Configurem els errors de PDO
    $connexio->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $connexio->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    // Si falla la connexio, aturem l'aplicacio
    die("Error de connexio: " . $e->getMessage());

}

?>
