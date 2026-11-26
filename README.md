# Pràctica 4 – Gestió d'articles i usuaris

## 1. Descripció del projecte

Aquesta pràctica consisteix a crear una aplicació web en PHP que permet gestionar articles mitjançant un sistema de registre i inici de sessió d'usuaris.

Els visitants poden consultar tots els articles sense necessitat de tenir un compte. En canvi, els usuaris registrats poden crear articles nous i editar únicament els articles que han publicat ells mateixos.

L'aplicació utilitza PHP, MySQL i PDO per gestionar les dades i les sessions dels usuaris.

## 2. Funcionament de l'aplicació

### Articles

- Tots els visitants poden veure els articles publicats.
- Els articles es mostren de cinc en cinc mitjançant un sistema de paginació.
- Els usuaris registrats poden crear articles nous.
- Cada usuari només pot editar els seus propis articles.
- No s'ha implementat l'opció d'eliminar articles.

**Justificació:** S'ha separat la consulta dels articles dels permisos d'edició. D'aquesta manera, tothom pot consultar el contingut, però només els propietaris poden modificar els seus articles.

### Registre d'usuaris

S'ha creat un formulari per registrar nous usuaris amb els camps següents:

- Nom.
- Correu electrònic.
- Contrasenya.
- Confirmació de la contrasenya.

Abans de crear un compte, es comprova que el correu sigui vàlid, que l'usuari no existeixi i que les dues contrasenyes coincideixin.

També es comprova la fortalesa de la contrasenya. Ha de tenir un mínim de 10 caràcters, una majúscula, una minúscula, un número i un símbol.

**Justificació:** Aquestes comprovacions eviten registres incorrectes i ajuden a protegir els comptes dels usuaris.

### Inici de sessió

Els usuaris poden iniciar sessió introduint el seu correu electrònic i la contrasenya.

El sistema comprova si l'usuari existeix a la base de dades i verifica que la contrasenya sigui correcta.

Si les dades són correctes, s'inicia una sessió i l'usuari pot accedir a les opcions disponibles per als usuaris registrats.

**Justificació:** D'aquesta manera, només els usuaris identificats poden accedir a les funcions de creació i edició d'articles.

### Seguretat de les contrasenyes

Les contrasenyes no es guarden directament a la base de dades. S'utilitza la funció `password_hash()` de PHP per guardar-les de manera segura.

Quan un usuari inicia sessió, s'utilitza `password_verify()` per comprovar la contrasenya introduïda.

**Justificació:** Així, si algú accedeix a la base de dades, no podrà veure directament les contrasenyes originals.

## 3. Sessions i cookies

S'han utilitzat sessions i cookies per mantenir la identificació dels usuaris.

- **Sessions:** Guarden la informació de l'usuari que ha iniciat sessió, com ara el seu identificador i el seu nom.
- **Cookies:** PHP les utilitza per mantenir l'identificador de sessió al navegador.

La sessió té una durada màxima de 40 minuts d'inactivitat. Cada vegada que l'usuari realitza una activitat, es reinicia aquest temps.

També es regenera l'identificador de sessió quan l'usuari inicia sessió per millorar la seguretat.

**Justificació:** Les sessions permeten recordar quin usuari està connectat sense haver de demanar les seves dades a cada pàgina. Les cookies permeten mantenir aquesta sessió al navegador.

## 4. Base de dades

La base de dades s'anomena `pt04_gerard_martinez` i conté dues taules principals:

### Taula `users`

Guarda la informació dels usuaris registrats:

- `id`: identificador de l'usuari.
- `Nom`: nom de l'usuari.
- `email`: correu electrònic, que és únic.
- `password`: contrasenya encriptada.

### Taula `articles`

Guarda els articles publicats:

- `ID`: identificador de l'article.
- `Nom`: títol de l'article.
- `Cos`: contingut de l'article.
- `user_id`: identificador de l'usuari que ha creat l'article.

La columna `user_id` està relacionada amb la columna `id` de la taula `users`.

Si s'elimina un usuari, els seus articles es mantenen, però deixen d'estar associats a aquell usuari.

**Justificació:** Separar els usuaris i els articles en dues taules permet relacionar cada article amb el seu autor i controlar qui el pot editar.

L'esquema de la base de dades es lliura al fitxer `pt04_gerard_martinez.sql`.

## 5. Organització dels fitxers

El projecte està organitzat de la manera següent:

- `index.php`: punt d'entrada principal de l'aplicació.
- `pdo_pst.php`: estableix la connexió amb la base de dades mitjançant PDO.
- `sessio.php`: inicia i controla les sessions dels usuaris.
- `controlador/`: conté els fitxers que gestionen les accions de l'aplicació.
  - `ArticleController.php`: gestiona els articles, la creació, l'edició i la paginació.
  - `UsuariController.php`: gestiona el registre, l'inici i el tancament de sessió.
  - `AuthController.php`: conté les funcions per comprovar si un usuari està autenticat i exigir l'inici de sessió.
- `model/`: conté les consultes a la base de dades.
  - `ArticleModel.php`: gestiona les operacions relacionades amb els articles.
  - `UsuariModel.php`: gestiona les operacions relacionades amb els usuaris.
- `vista/`: conté els formularis i les pàgines que veu l'usuari.
  - `articles.php`
  - `crear_article.php`
  - `editar_article.php`
  - `login.php`
  - `registre.php`
- `pt04_gerard_martinez.sql`: esquema i dades de la base de dades.

**Justificació:** S'ha separat el projecte en controladors, models i vistes per tenir el codi més ordenat i facilitar-ne el manteniment. Cada carpeta té una funció concreta.

## 6. Funcions i protecció de dades

S'han utilitzat funcions per evitar repetir codi i facilitar la gestió de les diferents parts de l'aplicació.

També s'han aplicat les mesures següents:

- Consultes preparades amb PDO per evitar injeccions SQL.
- `htmlspecialchars()` per evitar que el contingut introduït s'interpreti com a codi HTML.
- `password_hash()` i `password_verify()` per protegir les contrasenyes.
- Comprovació de la propietat dels articles abans de permetre'n l'edició.

**Justificació:** Aquestes mesures ajuden a evitar accessos no autoritzats i a protegir les dades de l'aplicació.

## 7. Git

Durant el desenvolupament de la pràctica s'ha utilitzat Git per guardar els canvis del projecte i tenir un historial de les diferents versions.

**Justificació:** Git permet recuperar versions anteriors del projecte i controlar els canvis realitzats durant el desenvolupament.

## 8. Funcionalitats opcionals

No s'ha implementat la recuperació de contrasenya, ja que era una funcionalitat opcional de la pràctica.

## 9. Conclusió

Amb aquesta pràctica s'ha creat una aplicació web que permet consultar articles públicament i gestionar-ne la creació i edició mitjançant usuaris registrats.

També s'han treballat conceptes de PHP, connexions amb bases de dades, consultes PDO, sessions, cookies, validació de formularis i seguretat de contrasenyes.
