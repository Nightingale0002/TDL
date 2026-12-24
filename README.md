# To Do App

Een fullstack To Do-app met een Vue.js-front-end, een Vanilla PHP API en
MySQL/MariaDB als database. De database is de enige bron van waarheid; de
front-end gebruikt geen `localStorage`.

## Installatie

1. Plaats de map `TDL` in de webroot van XAMPP, bijvoorbeeld
   `C:/xampp/htdocs/TDL`.
2. Start Apache en MySQL/MariaDB.
3. Open `database.sql` in phpMyAdmin of de MySQL-client en voer het script uit.
4. Controleer de databasegegevens in `config.php`. De standaardinstellingen
   zijn database `todo_app`, gebruiker `root` en een leeg wachtwoord.
5. Open [http://localhost/TDL/index.html](http://localhost/TDL/index.html).

Open `index.html` niet rechtstreeks via een `file://`-URL. Browsers voeren PHP
dan niet uit en de API kan daardoor geen JSON teruggeven. Gebruik altijd de
Apache-URL hierboven.

De Vue-runtime wordt via de unpkg CDN geladen. Voor gebruik zonder internet
kan Vue 3 lokaal worden gedownload en als scriptbestand worden opgenomen.

## API

Alle API-aanroepen lopen via `index.php`:

| URL | Functie |
| --- | --- |
| `index.php?cmd=all` | Geeft alle items terug als JSON. |
| `index.php?cmd=add&item=Boodschappen` | Voegt een item toe en geeft het nieuwe item terug. |
| `index.php?cmd=done&id=1` | Zet item 1 op `DONE`. |
| `index.php?cmd=remove&id=1` | Verwijdert item 1. |

Een succesvolle response bevat `success: true`; fouten bevatten
`success: false`, een HTTP-foutstatus en een beschrijvende `message`.

## Testen met Postman

Maak GET-requests naar de API-URL's hierboven. Test minimaal:

1. `all` met een lege en gevulde tabel.
2. `add` met een geldige tekst en zonder `item`.
3. `done` met een bestaand en onbekend ID.
4. `remove` met een bestaand en onbekend ID.
