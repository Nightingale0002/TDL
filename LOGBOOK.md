# Logboek van het project: TDL To Do App

## 1. Projectcontext

Het project bestaat uit een compacte webapplicatie voor het beheren van taken. De kernfunctionaliteit is eenvoudig: een gebruiker kan taken toevoegen, als afgerond markeren en verwijderen. De gegevens worden niet lokaal in de browser opgeslagen, maar in een MySQL-database. De codebase toont een klassieke, lichtgewicht opzet voor een PHP-backend met een Vue.js-frontend en een API-laag die JSON-antwoord terugstuurt.

Het project is opgebouwd rond een duidelijke scheiding tussen presentatie en data:

- Frontend: HTML + Vue 3 (via CDN)
- Backend: PHP (index.php)
- Database: MySQL/MariaDB
- Dataflow: browser `fetch()` naar `index.php?cmd=...`

Het document hieronder is gebaseerd op de broncode in `README.md`, `index.php`, `config.php`, `database.sql` en `index.html`.

## 2. Doel van het project

Het doel is om een kleine, gebruiksvriendelijke todo-app te bouwen die:

- taken kan tonen in een lijst;
- nieuwe taken kan toevoegen;
- taken kan markeren als `DONE`;
- taken kan verwijderen;
- alle wijzigingen vastlegt in een centrale database;
- eenvoudig te testen is via HTTP-requests.

De applicatie is bewust compact gehouden; er is geen authenticatie, geen accountbeheer en geen localStorage. De database is de enige bron van waarheid.

## 3. Projectopzet en architectuur

### 3.1 Frontend

In `index.html` wordt een Vue-app geïnitialiseerd. De gebruikersinterface bevat:

- een invoerveld voor nieuwe taken;
- een knop om een taak toe te voegen;
- een lijst met taken;
- per taak een checkbox om de taak als voltooid te markeren;
- een verwijderknop;
- een visuele statusweergave van "Open" en "Klaar".

De toestand van de UI wordt niet lokaal opgeslagen; bij het laden van de pagina wordt `loadTodos()` uitgevoerd, dat de API aanroept met `cmd=all`.

### 3.2 Backend API

De PHP API in `index.php` verwerkt requests in een `switch` op het `cmd`-parametertje:

- `all`: retourneert alle taken
- `add`: voegt een taak toe
- `done`: markeert een taak als voltooid
- `remove`: verwijdert een taak

De server gebruikt een `respond()`-functie waarbij JSON wordt teruggestuurd met een `success`-veld, een `message` en in sommige gevallen `data`.

De API bevat ook inputvalidatie:

- `id` moet een positief geheel getal zijn;
- `item` moet 1 tot 120 tekens bevatten;
- ongeldige requests leveren een HTTP-400-status op.

Bij databankproblemen of onvoorziene uitzonderingen wordt een passende foutmelding teruggegeven en de fout gelogd met `error_log()`.

### 3.3 Database

Het schema in `database.sql` definieert een tabel `todos` met de volgende velden:

- `id` (auto-increment, primaire sleutel)
- `item` (tekst, maximaal 120 tekens)
- `status` (`DONE` of `NOT DONE`)
- `created_at` (timestamp bij aanmaken)

De database wordt aangemaakt als `todo_app` met utf8mb4-codering. Hierdoor is het project geschikt voor Nederlandse teksten en standaard datamanipulatie.

## 4. Ontwikkelbeslissingen

### 4.1 Gebruik van PDO

De databasetoegang gebeurt via `PDO` in `config.php`. Dit biedt een veilige en gestandaardiseerde manier om SQL-query's uit te voeren, zowel voor `SELECT` als `INSERT`, `UPDATE` en `DELETE`. Er is expliciet `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` ingesteld, waardoor fouten als uitzonderingen worden opgevat en op een gecontroleerde manier in de API worden verwerkt.

### 4.2 JSON als communicatievorm

De app werkt via JSON in plaats van HTML-fragmenten. Dit maakt de backend goed testbaar en eenvoudig te integreren met een frontend framework. De frontend bouwt zijn requests met `URLSearchParams` en interpreteert antwoorden als JSON.

### 4.3 Simpele, toegankelijke UX

De UI is bewust klein en direct. Er is een duidelijke visuele status, gebruikersfeedback in de vorm van success- en foutmeldingen, en een `disabled`-state tijdens asynchrone bewerkingen. De app is ontworpen voor snelle interactie, niet voor uitgebreide productiviteitshulpmiddelen.

## 5. Uitvoeringslog

### 5.1 Initiële opzet

De basis is ontworpen als een kleine fullstack-app zonder buildtooling. De projectstructuur is direct en laagdrempelig:

- `index.html` bevat de UI en de JavaScript-logic
- `index.php` bevat de API en de databaseaanroepen
- `config.php` bevat de databaseconfiguratie
- `database.sql` bevat het database-schema
- `styles.css` verzorgt de weergave

### 5.2 Backend-API implementatie

De API is geprogrammeerd volgens een vaste patroon:

1. `cmd` wordt uit `$_GET` gelezen.
2. Een relevante `switch`-case wordt uitgevoerd.
3. Voor `add`, `done` en `remove` worden voorbereide statements gebruikt.
4. De response wordt teruggegeven in JSON.
5. Fouten worden gecatcht en netjes teruggestuurd met HTTP-statuscodes.

### 5.3 Frontend-integratie

De frontend roept de backend aan via `fetch` en verwerkt de JSON-responses. Bij `addTodo()` wordt het nieuw aangemaakte item direct aan de lijst toegevoegd, zodat de UX responsief blijft. Bij `completeTodo()` en `removeTodo()` worden de lokale UI-statussen direct bijgewerkt nadat de server de opdracht heeft bevestigd.

### 5.4 Validatie en testplan

In de README staat expliciet een testplan voor Postman. Dit omvat het testen van:

- `all` bij een lege en gevulde tabel
- `add` met geldige input en zonder `item`
- `done` met bestaand en onbekend ID
- `remove` met bestaand en onbekend ID

Dit maakt het project goed te verifiëren zonder complexe tooling.

## 6. Operationele notities

### 6.1 Lokale uitvoering

De README geeft aan dat de projectmap geplaatst moet worden in de webroot van XAMPP, bijvoorbeeld:

`C:/xampp/htdocs/TDL`

Vervolgens moeten Apache en MySQL/MariaDB actief zijn. De app moet worden geopend via een HTTP-URL, niet via `file://`. Dit is essentieel, omdat de frontend de PHP-API aanroept en alleen via de webserver de server-side code correct kan draaien.

### 6.2 Databaseconfiguratie

Standaard is de applicatie geconfigureerd voor:

- host: `127.0.0.1`
- database: `todo_app`
- gebruiker: `root`
- wachtwoord: leeg

Het SQL-script maakt de database en tabel automatisch aan wanneer het wordt uitgevoerd.

## 7. Beperkingen en aandachtspunten

Hoewel het project functioneel is, is het bewust niet ontworpen als een productieklaar applicatiesysteem. Er zijn enkele relevante aandachtspunten:

- geen gebruikersauthenticatie;
- geen CSRF- of XSRF-bescherming voor browserrequests;
- geen rate limiting of server-side brute-force beveiliging;
- geen geavanceerde validatie of auditlog voor wijzigingen;
- geen moderne build- of deploymentpipeline;
- geen ondersteuning voor meerdere gebruikers of projectstructuren.

Deze beperkingen passen bij het doel van het project: een compacte, didactische en eenvoudig inzetbare todo-app.

## 8. Conclusie

TDL is een compacte, goed georganiseerde todo-app met een heldere architectuur: een Vue-based frontend, een PHP-API en een MySQL-backend. Het project is bedoeld om in een lokaal ontwikkelomgeving snel te draaien, eenvoudig te testen en gemakkelijk uit te breiden.

Het is een solide voorbeeld van een lichtgewicht fullstack-app waarbij de database de bron van waarheid is en de gebruiker via een moderne webinterface eenvoudig taken kan beheren.

## 9. Samenvatting van de status

Status: functioneel als lokale prototype / leerproject

- Frontend: werkend
- API: werkend
- Database: werkend bij juiste config
- Gebruiksscenario: lokaal ontwikkelen en testen
- Niveau: compact en educatief, niet production-grade
