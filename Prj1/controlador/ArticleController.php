
<?php
// Autor: [Nom Cognom]
// Controlador encarregat dels articles i la paginacio.

require_once __DIR__ . '/../pdo_pst.php';
require_once __DIR__ . '/../model/ArticleModel.php';
require_once __DIR__ . '/AuthController.php';

$model = new ArticleModel($connexio);

$accio = $_GET['accio'] ?? 'llistar';

// CREAR ARTICLE
if ($accio === 'crear') {

    exigirLogin();

    $errors = [];
    $nom = '';
    $cos = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nom = trim($_POST['nom'] ?? '');
        $cos = trim($_POST['cos'] ?? '');

        if ($nom === '' || $cos === '') {

            $errors[] = "Has d'omplir el titol i el contingut.";

        } else {

            $model->crear(
                $nom,
                $cos,
                $_SESSION['usuari_id']
            );

            header('Location: index.php');
            exit;

        }

    }

    require __DIR__ . '/../vista/crear_article.php';
    exit;
}

// EDITAR ARTICLE
if ($accio === 'editar') {

    exigirLogin();

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    $article = $id ? $model->obtenirPerId($id) : false;

    // Comprovem que l'article existeixi i sigui de l'usuari
    if (
        !$article ||
        (int) $article['usuari_id'] !== (int) $_SESSION['usuari_id']
    ) {

        http_response_code(403);
        die("No tens permis per editar aquest article.");

    }

    $errors = [];

    $nom = $article['nom'];
    $cos = $article['cos'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nom = trim($_POST['nom'] ?? '');
        $cos = trim($_POST['cos'] ?? '');

        if ($nom === '' || $cos === '') {

            $errors[] = "Has d'omplir el titol i el contingut.";

        } else {

            $model->editarPropi(
                $id,
                $nom,
                $cos,
                $_SESSION['usuari_id']
            );

            header('Location: index.php');
            exit;

        }

    }

    require __DIR__ . '/../vista/editar_article.php';
    exit;
}

// LLISTAR ARTICLES I PAGINACIO

$articlesPerPagina = 5;

$totalArticles = $model->obtenirTotalArticles();

// Calculem el total de pagines
$totalPagines = max(
    1,
    (int) ceil($totalArticles / $articlesPerPagina)
);

// Obtenim la pagina actual
$pagina = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT);

$pagina = $pagina && $pagina > 0 ? $pagina : 1;

// Evitem pagines inexistents
$pagina = min($pagina, $totalPagines);

// Calculem l'offset
$offset = ($pagina - 1) * $articlesPerPagina;

// Obtenim els articles
$articles = $model->obtenirArticles(
    $articlesPerPagina,
    $offset
);

// Carreguem la vista
require __DIR__ . '/../vista/articles.php';

?>
