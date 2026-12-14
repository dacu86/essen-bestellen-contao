# Speisekarte & Online-Bestellung für Contao – essen-bestellen.com

Contao-Erweiterung (Contao 5.7 und 6.0) für Restaurants. Gegenstück zum WordPress-Plugin
`essen-bestellen-speisekarte`; beide sprechen dieselbe Schnittstelle der Plattform an
(Beschreibung dort: `docs/SCHNITTSTELLE.md`). Der Code der Plattform ist nicht Teil dieses Pakets.

## Was die Erweiterung kann

- Backend-Bereich **Speisekarte** (unter „Inhalte“): Speisekarte → Kategorien → Gerichte.
- Zwei Betriebsarten je Speisekarte:
  - **Hier in Contao pflegen** – Gerichte, Preise, Größen, Allergene, Zusatzstoffe, Kennzeichnungen,
    Bild, „heute ausverkauft“, Öffnungszeiten, abweichende Tage, Betriebsferien.
  - **Von essen-bestellen.com übernehmen** – Schlüssel eintragen, Karte, Zeiten und Bewertungen kommen
    automatisch (Abruf höchstens alle fünf Minuten, letzte gute Antwort bleibt bei Störungen stehen).
- Vier Inhaltselemente (Gruppe „Restaurant“): Speisekarte, Öffnungszeiten, Bestellknopf, Bewertungen.
- Angaben für Suchmaschinen (schema.org: Restaurant, Menü, Öffnungszeiten, Bestellmöglichkeit).
- **Online-Bestellung anfragen**: schickt auf Knopfdruck eine Anfrage samt der hier gepflegten Karte
  an essen-bestellen.com. Ohne diesen Knopf wird nichts übertragen.

## Screenshots

| | |
|---|---|
| ![Speisekarte auf der Website](docs/screenshots/website.png) Speisekarte und Öffnungszeiten auf der Website | ![Gerichte einer Kategorie](docs/screenshots/gerichte.png) Gerichte einer Kategorie im Backend |
| ![Gericht bearbeiten](docs/screenshots/gericht.png) Gericht bearbeiten: Preis, Größen, Allergene, Kennzeichnungen | ![Einstellungen der Speisekarte](docs/screenshots/einstellungen.png) Einstellungen: Restaurant und Öffnungszeiten |
| ![Online-Bestellung anfragen](docs/screenshots/anfrage.png) Online-Bestellung anfragen | |

## Aufbau

    src/Data/            Zeiten-Logik, eigene Karte (LocalSource), Abruf (RemoteSource), Google-Daten
    src/Controller/      Inhaltselemente und die Backend-Seite „Online-Bestellung anfragen“
    src/EventListener/   Prüfregeln der Eingabemasken
    contao/dca/          Tabellen tl_ebsk_menu, tl_ebsk_category, tl_ebsk_dish, Felder in tl_content
    contao/templates/    Twig-Vorlagen (überschreibbar wie jede Contao-Vorlage)
    contao/languages/    Deutsch und Englisch
    public/              Gestaltung (übernimmt Schrift und Farben des Themes) und Filter-Skript

## Testumgebung

Die Contao-Dateien liegen außerhalb des Repos (rund 600 MB), zum Beispiel:

    export CONTAO_ORT=/pfad/mit/platz/contao57 && mkdir -p $CONTAO_ORT/{db,contao,cache}
    cd dev
    docker compose run --rm web composer create-project contao/managed-edition:5.7.* .
    docker compose run --rm web sh -c 'composer config repositories.ebsk "{\"type\":\"path\",\"url\":\"/bundle\"}" \
      && composer require essen-bestellen/contao-speisekarte:@dev'
    docker compose run --rm web sh -c 'php vendor/bin/contao-console contao:migrate -n \
      && php vendor/bin/contao-console contao:user:create --username=admin --name=Admin --email=admin@example.org --password=test-passwort-1 --language=de --admin'
    docker compose up -d
    docker compose exec -T db mariadb -ucontao -pcontao contao < testdaten.sql

Danach: http://localhost:8091 (Website) und http://localhost:8091/contao (admin / test-passwort-1).
Die Erweiterung fragt in der Testumgebung die lokale Plattform auf Port 3030 (`EBSK_API_URL`,
`EBSK_TRANSFER_URL` in `docker-compose.yml`).

Konsolenbefehle brauchen mehr Speicher als üblich: `php -d memory_limit=1G vendor/bin/contao-console …`

Zeiten-Logik ohne Contao prüfen: `php dev/pruefung.php`

## Stand

Geprüft auf Contao 5.7.18 mit PHP 8.3 und auf Contao 6.0.8 mit PHP 8.4: Installation, Verwaltung
(Speisekarten, Kategorien, Gerichte, Schlüssel verbinden, Anfrage senden) und Ausgabe der vier Elemente.
Rechte für Benutzer ohne Admin-Status, Produktivmodus und Gerichtbilder wurden nur auf 5.7 geprüft.

Rechte: Für die Speisekarte genügt der Zugriff auf das Backend-Modul „Speisekarte“; einzelne Feldrechte
sind nicht nötig. Betriebsart und Schlüssel bleiben Administratoren vorbehalten. Für die Inhaltselemente
gelten wie üblich die Feldrechte von `tl_content`.

Die Texte in `dev/testdaten.sql` sind so kodiert, wie Contao 5 sie speichert. Contao 6 speichert Eingaben
unkodiert; dort die Testdaten über die Verwaltung anlegen.
