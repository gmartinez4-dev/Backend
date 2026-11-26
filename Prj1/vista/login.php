
<?php
// Autor: [Nom Cognom]
// Formulari d'inici de sessio.
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sessio</title>
</head>

<body>

    <h1>Iniciar sessio</h1>

    <?php if (isset($_GET['registre']) && $_GET['registre'] === 'correcte'): ?>

        <p>Registre correcte. Ara ja pots iniciar sessio.</p>

    <?php endif; ?>

    <!-- Mostrem els errors -->
    <?php foreach ($errors as $error): ?>

        <p style="color:red">
            <?= htmlspecialchars($error) ?>
        </p>

    <?php endforeach; ?>

    <!-- Formulari de login -->
    <form action="../controlador/UsuariController.php?accio=login" method="POST">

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
        >

        <br><br>

        <button type="submit">
            Entrar
        </button>

    </form>

    <p>
        Encara no tens compte?

        <a href="../controlador/UsuariController.php?accio=registre">
            Registra't
        </a>
    </p>

    <p>
        <a href="../index.php">
            Tornar als articles
        </a>
    </p>

</body>

</html>
