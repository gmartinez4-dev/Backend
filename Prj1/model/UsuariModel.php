
<?php
// Autor: [Nom Cognom]
// Consultes de la taula users.

class UsuariModel {
    private $connexio;

    public function __construct($connexio) {
        $this->connexio = $connexio;
    }

    // Busca un usuari pel seu correu electronic.
    public function obtenirPerEmail($email) {

        $sql = 'SELECT
                    id,
                    Nom AS nom,
                    email,
                    password
                FROM users
                WHERE email = :email';

        $consulta = $this->connexio->prepare($sql);
        $consulta->execute([':email' => $email]);

        return $consulta->fetch();
    }

    // Crea un usuari nou.
    public function crear($nom, $email, $passwordEncriptada) {

        $sql = 'INSERT INTO users (Nom, email, password)
                VALUES (:nom, :email, :password)';

        $consulta = $this->connexio->prepare($sql);

        return $consulta->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':password' => $passwordEncriptada
        ]);
    }
}
?>
