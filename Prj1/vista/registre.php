
<?php
// Autor: [Nom Cognom]
// Formulari de registre d'usuaris.
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registre</title>
</head>

<body>

    <h1>Crear un compte</h1>

    <!-- Mostrem els errors -->
    <?php foreach ($errors as $error): ?>

        <p style="color:red">
            <?= htmlspecialchars($error) ?>
        </p>

    <?php endforeach; ?>

    <!-- Formulari de registre -->
    <form action="../controlador/UsuariController.php?accio=registre" method="POST">

        <label for="nom">Nom:</label>

        <br>

        <input
            type="text"
            id="nom"
            name="nom"
            required
            value="<?= htmlspecialchars($nom) ?>"
        >

        <br><br>

        <label for="email">Correu electronic:</label>

        <br>

        <input
            type="email"
            id="email"
            name="email"
            required
            value="<?= htmlspecialchars($email) ?>"
        >

        <br><br>

        <label for="password">Contrasenya:</label>

        <br>

        <input
            type="password"
            id="password"
            name="password"
            required
            minlength="10"
        >

        <br>

        <small>
            Minim 10 caracters, una majuscula, una minuscula,
            un numero i un simbol.
        </small>

        <br><br>

        <label for="confirmacio">Repeteix la contrasenya:</label>

        <br>

        <input
            type="password"
            id="confirmacio"
            name="confirmacio"
            required
        >

        <br><br>

        <button type="submit">
            Registrar-me
        </button>

    </form>

    <p>
        Ja tens compte?

        <a href="../controlador/UsuariController.php?accio=login">
            Inicia sessio
        </a>
    </p>

    <p>
        <a href="../index.php">
            Tornar als articles
        </a>
    </p>

</body>

</html>
