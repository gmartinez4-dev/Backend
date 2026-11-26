
<?php
// Autor: [Nom Cognom]
// Funcions per comprovar l'autenticacio.

require_once __DIR__ . '/../sessio.php';

// Comprovem si l'usuari ha iniciat sessio
function usuariAutenticat() {

    return isset($_SESSION['usuari_id']);

}

// Obliguem l'usuari a iniciar sessio
function exigirLogin() {

    if (!usuariAutenticat()) {

        header('Location: controlador/UsuariController.php?accio=login');
        exit;

    }

}

?>
