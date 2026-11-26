
<?php
// Autor: [Nom Cognom]
// Vista principal dels articles.
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Articles</title>
</head>

<body>

    <h1>Articles</h1>

    <!-- Menu de navegacio -->
    <nav>

        <?php if (usuariAutenticat()): ?>

            <p>
                Hola, <?= htmlspecialchars($_SESSION['usuari_nom']) ?>

                |

                <a href="index.php?accio=crear">
                    Crear article
                </a>

                |

                <a href="controlador/UsuariController.php?accio=logout">
                    Tancar sessio
                </a>
            </p>

        <?php else: ?>

            <p>
                <a href="controlador/UsuariController.php?accio=login">
                    Iniciar sessio
                </a>

                |

                <a href="controlador/UsuariController.php?accio=registre">
                    Registrar-se
                </a>
            </p>

        <?php endif; ?>

    </nav>

    <hr>

    <!-- Div on mostrem els articles -->
    <div id="articles">

        <?php if (empty($articles)): ?>

            <p>Encara no hi ha articles publicats.</p>

        <?php endif; ?>

        <?php foreach ($articles as $article): ?>

            <article>

                <h2>
                    <?= htmlspecialchars($article['nom']) ?>
                </h2>

                <p>
                    <?= nl2br(htmlspecialchars($article['cos'])) ?>
                </p>

                <p>
                        <strong>Autor:</strong>

                            <?php if (usuariAutenticat()): ?>

                                 <?= htmlspecialchars($article['autor'] ?? 'Anònim') ?>

                            <?php else: ?>

                                Anónimo

                                <?php endif; ?>
                </p>

                <!-- Nomes podem editar els nostres articles -->
                <?php if (
                    usuariAutenticat() &&
                    $article['usuari_id'] !== null &&
                    (int) $article['usuari_id'] === (int) $_SESSION['usuari_id']
                ): ?>

                    <a href="index.php?accio=editar&id=<?= (int) $article['id'] ?>">
                        Editar el meu article
                    </a>

                <?php endif; ?>

            </article>

            <hr>

        <?php endforeach; ?>

    </div>

    <!-- Div de paginacio -->
    <div id="paginacio">

        <?php if ($pagina > 1): ?>

            <a href="index.php?pagina=<?= $pagina - 1 ?>">
                Anterior
            </a>

        <?php endif; ?>

        <span>
            Pagina <?= $pagina ?> de <?= $totalPagines ?>
        </span>

        <?php if ($pagina < $totalPagines): ?>

            <a href="index.php?pagina=<?= $pagina + 1 ?>">
                Seguent
            </a>

        <?php endif; ?>

    </div>

</body>

</html>
