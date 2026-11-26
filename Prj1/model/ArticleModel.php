
<?php
// Autor: [Nom Cognom]
// Consultes de la taula articles.

class ArticleModel {
    private $connexio;

    public function __construct($connexio) {
        $this->connexio = $connexio;
    }

    // Compta tots els articles per calcular la paginacio.
    public function obtenirTotalArticles() {
        $consulta = $this->connexio->prepare(
            'SELECT COUNT(*) FROM articles'
        );
        $consulta->execute();

        return (int) $consulta->fetchColumn();
    }

    // Obte els articles i el nom de l'autor.
    public function obtenirArticles($limit, $offset) {

        $sql = 'SELECT
                    articles.ID AS id,
                    articles.Nom AS nom,
                    articles.Cos AS cos,
                    articles.user_id AS usuari_id,
                    users.Nom AS autor
                FROM articles
                LEFT JOIN users
                    ON articles.user_id = users.id
                ORDER BY articles.ID DESC
                LIMIT :limit OFFSET :offset';

        $consulta = $this->connexio->prepare($sql);

        $consulta->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $consulta->bindValue(':offset', (int) $offset, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->fetchAll();
    }

    // Busca un article concret.
    public function obtenirPerId($id) {

        $sql = 'SELECT
                    ID AS id,
                    Nom AS nom,
                    Cos AS cos,
                    user_id AS usuari_id
                FROM articles
                WHERE ID = :id';

        $consulta = $this->connexio->prepare($sql);
        $consulta->execute([':id' => $id]);

        return $consulta->fetch();
    }

    // Crea un article assignant-li l'usuari autenticat.
    public function crear($nom, $cos, $usuariId) {

        $sql = 'INSERT INTO articles (Nom, Cos, user_id)
                VALUES (:nom, :cos, :usuari_id)';

        $consulta = $this->connexio->prepare($sql);

        return $consulta->execute([
            ':nom' => $nom,
            ':cos' => $cos,
            ':usuari_id' => $usuariId
        ]);
    }

    // Actualitza un article nomes si pertany a l'usuari autenticat.
    public function editarPropi($id, $nom, $cos, $usuariId) {

        $sql = 'UPDATE articles
                SET Nom = :nom, Cos = :cos
                WHERE ID = :id AND user_id = :usuari_id';

        $consulta = $this->connexio->prepare($sql);

        $consulta->execute([
            ':nom' => $nom,
            ':cos' => $cos,
            ':id' => $id,
            ':usuari_id' => $usuariId
        ]);

        return $consulta->rowCount();
    }
}
?>
