
<?php
// Autor: [Nom Cognom]
// Gestionem les sessions dels usuaris.

// Temps maxim d'inactivitat: 40 minuts
$duradaSessio = 40 * 60;

// Configurem la cookie de sessio
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Iniciem la sessio
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Comprovem si han passat 40 minuts sense activitat
if (
    isset($_SESSION['ultima_activitat']) &&
    time() - $_SESSION['ultima_activitat'] > $duradaSessio
) {

    // Eliminem la sessio anterior
    $_SESSION = [];
    session_destroy();

    // Creem una sessio nova
    session_start();
    session_regenerate_id(true);
}

// Actualitzem l'ultima activitat
$_SESSION['ultima_activitat'] = time();

?>
