
<?php
// Autor: [Nom Cognom]
// Controlador encarregat de gestionar els usuaris.

require_once __DIR__ . '/../sessio.php';
require_once __DIR__ . '/../pdo_pst.php';
require_once __DIR__ . '/../model/UsuariModel.php';

$modelUsuari = new UsuariModel($connexio);

$accio = $_GET['accio'] ?? 'login';

// Tancar sessio
if ($accio === 'logout') {

    $_SESSION = [];

    // Eliminem la cookie de sessio
    if (ini_get('session.use_cookies')) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );

    }

    session_destroy();

    header('Location: ../index.php');
    exit;
}

// REGISTRE D'USUARIS
if ($accio === 'registre') {

    $errors = [];
    $nom = '';
    $email = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');

        $password = $_POST['password'] ?? '';
        $confirmacio = $_POST['confirmacio'] ?? '';

        // Comprovem el nom
        if ($nom === '') {
            $errors[] = "Has d'introduir el nom.";
        }

        // Comprovem el correu
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "El correu electronic no es valid.";
        }

        // Comprovem si l'usuari ja existeix
        if ($modelUsuari->obtenirPerEmail($email)) {
            $errors[] = "Aquest usuari ja existeix.";
        }

        // Comprovem que les contrasenyes coincideixin
        if ($password !== $confirmacio) {
            $errors[] = "Les contrasenyes no coincideixen.";
        }

        // Comprovem la fortalesa de la contrasenya
        if (!preg_match(
            '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{10,}$/',
            $password
        )) {
            $errors[] = "La contrasenya ha de tenir minim 10 caracters, una majuscula, una minuscula, un numero i un simbol.";
        }

        // Si no hi ha errors, registrem l'usuari
        if (empty($errors)) {

            // Encriptem la contrasenya
            $passwordEncriptada = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            try {

                $modelUsuari->crear(
                    $nom,
                    $email,
                    $passwordEncriptada
                );

                header('Location: UsuariController.php?accio=login&registre=correcte');
                exit;

            } catch (PDOException $e) {

                $errors[] = "No s'ha pogut completar el registre. Comprova el correu electronic.";

            }

        }

    }

    require __DIR__ . '/../vista/registre.php';
    exit;
}

// INICI DE SESSIO
$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Busquem l'usuari
    $usuari = $modelUsuari->obtenirPerEmail($email);

    // Comprovem la contrasenya
    if ($usuari && password_verify($password, $usuari['password'])) {

        // Regenerem l'identificador de sessio
        session_regenerate_id(true);

        $_SESSION['usuari_id'] = (int) $usuari['id'];
        $_SESSION['usuari_nom'] = $usuari['nom'];

        $_SESSION['ultima_activitat'] = time();

        header('Location: ../index.php');
        exit;

    } else {

        $errors[] = "El correu o la contrasenya no son correctes.";

    }

}

require __DIR__ . '/../vista/login.php';

?>
