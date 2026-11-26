
<?php
// Autor: [Nom Cognom]
// Formulari per editar articles propis.
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar article</title>
</head>

<body>

    <h1>Editar article</h1>

    <!-- Mostrem els errors -->
    <?php foreach ($errors as $error): ?>

        <p style="color:red">
            <?= htmlspecialchars($error) ?>
        </p>

    <?php endforeach; ?>

    <form
        method="POST"
        action="index.php?accio=editar&amp;id=<?= (int) $article['id'] ?>"
    >

        <label for="nom">Titol:</label>

        <br>

        <input
            type="text"
            id="nom"
            name="nom"
            required
            value="<?= htmlspecialchars($nom) ?>"
        >

        <br><br>

        <label for="cos">Contingut:</label>

        <br>

        <textarea
            id="cos"
            name="cos"
            required
            rows="8"
            cols="50"
        ><?= htmlspecialchars($cos) ?></textarea>

        <br><br>

        <button type="submit">
            Guardar canvis
        </button>

    </form>

    <p>
        <a href="index.php">
            Tornar als articles
        </a>
    </p>

</body>

</html>
