# Pràctica PT04 - Gestió d'articles amb PHP

## 1. Objectiu

En aquesta pràctica he continuat treballant amb el projecte anterior de paginació d'articles. Aquesta vegada he afegit un sistema de registre i inici de sessió perquè els usuaris puguin tenir el seu propi compte i gestionar els articles que han creat.

La pàgina principal és pública, de manera que qualsevol persona pot entrar i veure tots els articles sense haver d'iniciar sessió. En canvi, per crear, modificar o eliminar articles és necessari estar registrat i haver iniciat sessió.

## 2. Base de dades

Per guardar les dades he utilitzat MySQL i he creat una base de dades anomenada `pt_04_jean_romero`.

He utilitzat dues taules:

- `users`: guarda el nom, el correu electrònic i la contrasenya dels usuaris.
- `articles`: guarda el DNI, el títol i el contingut dels articles.

També he afegit el camp `user_id` a la taula d'articles. D'aquesta manera puc saber quin usuari ha creat cada article i controlar qui el pot modificar o eliminar.

## 3. Connexió amb MySQL

La connexió amb la base de dades la faig des del fitxer `database.php`, utilitzant PDO.

He separat la connexió de la resta del codi perquè sigui més fàcil reutilitzar-la als diferents fitxers i no haver de repetir la mateixa connexió.

## 4. Registre d'usuaris

He creat un formulari perquè els usuaris puguin crear un compte introduint el seu nom, el correu electrònic i la contrasenya dues vegades.

Abans de guardar les dades, comprovo que:

- No hi hagi cap camp buit.
- El correu electrònic tingui un format correcte.
- El correu no estigui utilitzat per un altre usuari.
- Les dues contrasenyes siguin iguals.
- La contrasenya tingui una fortalesa mínima.

Si l'usuari s'equivoca, es mostra un missatge indicant quin és el problema. També es conserven les dades que ja havia escrit, excepte les contrasenyes, que s'han de tornar a introduir.

## 5. Protecció de les contrasenyes

Les contrasenyes no es guarden directament a la base de dades. He utilitzat `password_hash()` perquè PHP en guardi un hash segur.

Després, quan l'usuari inicia sessió, utilitzo `password_verify()` per comprovar si la contrasenya introduïda coincideix amb la que es va registrar.

Així evito tenir les contrasenyes originals guardades a la base de dades.

## 6. Inici de sessió

He creat un formulari d'inici de sessió on l'usuari ha d'introduir el seu correu electrònic i la contrasenya.

El fitxer `login.php` busca el correu a la base de dades i comprova la contrasenya. Si les dades són correctes, inicia la sessió i redirigeix l'usuari a la pàgina principal.

Si alguna dada és incorrecta, mostra un missatge d'error i permet tornar-ho a intentar.

## 7. Sessions i cookies

Per mantenir l'usuari connectat mentre navega per la pàgina he utilitzat sessions i cookies.

Les sessions serveixen per guardar les dades de l'usuari al servidor, com ara el seu identificador i el seu nom.

Les cookies permeten que el navegador conservi l'identificador de sessió i així es pugui reconèixer l'usuari quan passa d'una pàgina a una altra.

He creat el fitxer `sesion.php` per controlar la durada de la sessió i comprovar el temps que fa que l'usuari no té activitat. La durada d'inactivitat configurada és de 40 minuts.

No guardo mai la contrasenya dins de les cookies.

## 8. Tancar sessió

També he afegit l'opció de tancar sessió mitjançant el fitxer `logout.php`.

Quan l'usuari tanca la sessió, s'eliminen les dades guardades i torna a la pàgina principal. A partir d'aquell moment ja no pot modificar ni eliminar articles.

## 9. Gestió dels articles

He modificat el fitxer `Article.php` perquè la gestió dels articles depengui de l'usuari que ha iniciat sessió.

Quan un usuari crea un article, es guarda també el seu identificador a `user_id`. Això em permet comprovar qui és el propietari de cada article.

He fet que cada usuari només pugui modificar o eliminar els articles que ha creat. Els articles dels altres usuaris es poden veure, però no es poden modificar.

Aquesta comprovació també es fa des de PHP, no només amagant els botons de la pàgina, perquè un usuari no pugui accedir a les operacions d'un altre article enviant una petició directament.

## 10. Paginació i cerca

He mantingut la paginació que vaig fer a la pràctica anterior.

He decidit mostrar 5 articles per pàgina:

    $porPagina = 5;

D'aquesta manera, els articles queden més ordenats i no es mostren tots de cop.

Per calcular el nombre de pàgines utilitzo `ceil()`, i per saber quins articles s'han de mostrar a cada pàgina calculo l'offset.

També he mantingut la cerca d'articles pel DNI. Quan faig una cerca, puc continuar canviant de pàgina sense perdre el DNI que he introduït.

He afegit els enllaços per anar a la primera pàgina, a l'anterior, a la següent i a l'última.

## 11. Fitxers del projecte

Aquests són alguns dels fitxers principals que he utilitzat:

- `index.php`: és la pàgina principal on es mostren els articles.
- `database.php`: conté la connexió amb MySQL.
- `Article.php`: conté les funcions per treballar amb els articles.
- `login.html`: conté el formulari d'inici de sessió.
- `login.php`: comprova les dades de l'usuari.
- `registre.php`: gestiona el registre dels usuaris.
- `sesion.php`: controla les sessions i les cookies.
- `logout.php`: serveix per tancar la sessió.
- `estilo.css`: conté els estils de la pàgina.

## 12. Conclusió

Amb aquesta pràctica he pogut ampliar el projecte anterior i afegir-hi un sistema d'usuaris.

He après a treballar amb sessions i cookies, a connectar PHP amb MySQL mitjançant PDO i a guardar les contrasenyes de manera segura.

Una de les parts més importants ha estat controlar que cada usuari només pugui modificar i eliminar els seus propis articles, mentre que la resta de persones poden continuar consultant tots els articles públicament.