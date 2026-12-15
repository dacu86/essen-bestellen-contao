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
    Extras und Auswahl eines Gerichts (Beläge, Soßen, Beilagen – mit Regel und Aufpreis) erscheinen
    aufklappbar unter dem Gericht (ab Version 1.1.0).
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

## Installation

Voraussetzungen: Contao 5.7 oder 6.0, PHP ab 8.3.

**Mit dem Contao Manager:** Nach `essen-bestellen/contao-speisekarte` suchen, Paket hinzufügen, Änderungen
anwenden und anschließend die Datenbank aktualisieren.

**Mit Composer:**

    composer require essen-bestellen/contao-speisekarte
    php vendor/bin/contao-console contao:migrate

## Einrichtung in fünf Schritten

1. **Speisekarte anlegen.** Im Backend unter „Inhalte → Speisekarte“ auf „Neue Speisekarte“ klicken und eine
   Bezeichnung vergeben, zum Beispiel den Namen des Restaurants.
2. **Betriebsart wählen** („Woher kommt die Speisekarte?“):
   - *Hier in Contao pflegen* – Gerichte und Öffnungszeiten werden in Contao eingetragen. Kein Konto nötig.
   - *Von essen-bestellen.com übernehmen* – Schlüssel eintragen (steht im Konto bei essen-bestellen.com unter
     „Eigene Website“, beginnt mit `eb_`). Karte, Zeiten und Bewertungen kommen dann von dort; die Schritte 3
     und 4 entfallen.
3. **Restaurant und Öffnungszeiten eintragen.** Adresse und Telefon in derselben Maske. Öffnungszeiten je Tag in
   der Form `11:30-14:30, 17-22`, ein Ruhetag bleibt leer. Abweichende Tage zeilenweise, zum Beispiel
   `24.12.2026: 11-14` oder `25.12.2026: geschlossen`. Betriebsferien mit erstem und letztem Tag.
4. **Kategorien und Gerichte anlegen.** In der Liste der Speisekarten auf das Symbol „Kategorien und Gerichte“ klicken,
   Kategorien anlegen (zum Beispiel Vorspeisen, Pizza, Getränke) und darin die Gerichte: Name, Beschreibung,
   Preis, Allergene, Zusatzstoffe, Kennzeichnungen, auf Wunsch ein Bild. Mehrere Größen je Zeile als
   `Klein = 8,50`; das Preisfeld bleibt dann leer. Die Reihenfolge lässt sich durch Ziehen ändern.
   „Heute ausverkauft“ gilt nur für den laufenden Tag und endet von selbst.
5. **Inhaltselemente einfügen.** Im Artikel der gewünschten Seite ein neues Inhaltselement aus der Gruppe
   „Restaurant“ anlegen und die Speisekarte auswählen:

   | Element | Einstellungen |
   |---|---|
   | Speisekarte | Bilder, Filter (vegetarisch, vegan …), Sprungmarken zu den Kategorien, Allergene und Zusatzstoffe, Bestellknopf unter der Karte |
   | Öffnungszeiten | „Jetzt geöffnet“ anzeigen |
   | Bestellknopf | Beschriftung, schwebend am unteren Rand |
   | Bewertungen | Anzahl (höchstens 10); nur im verbundenen Betrieb gefüllt |

Der Bestellknopf erscheint nur, wenn ein Link zur Online-Bestellung hinterlegt ist (eigenständig: Feld
„Link zur Online-Bestellung“; verbunden: kommt von essen-bestellen.com).

## Online-Bestellung anfragen

Wer die Karte in Contao gepflegt hat und Bestellungen online annehmen möchte, klickt in der Liste der
Speisekarten auf das Symbol „Online-Bestellung anfragen“. Das Formular schickt die Kontaktangaben, die Adresse
des Restaurants, die Öffnungszeiten und die eingetragene Karte einmalig an essen-bestellen.com
([Datenschutzerklärung](https://essen-bestellen.com/datenschutz)). Fotos und Besucherdaten werden nicht
übertragen. Ohne diesen Klick sendet die Erweiterung im eigenständigen Betrieb nichts nach außen.

## Rechte

Für Benutzer ohne Administrator-Status genügt in der Benutzergruppe der Zugriff auf das Backend-Modul
„Speisekarte“; einzelne Feldrechte sind nicht nötig. Betriebsart und Schlüssel bleiben Administratoren
vorbehalten. Für die Inhaltselemente gelten wie üblich die Feldrechte von `tl_content`.

## Gestaltung anpassen

Die Ausgabe übernimmt Schrift und Farben des Themes. Die Akzentfarbe für Knöpfe und Filter lässt sich je
Speisekarte einstellen. Die Twig-Vorlagen liegen unter `content_element/ebsk_*` und können wie jede
Contao-Vorlage überschrieben werden (Template Studio).

## Häufige Fragen

**„Jetzt geöffnet“ stimmt nicht.** Die Seite kommt aus einem Seiten-Cache. Für die Seite mit den
Öffnungszeiten eine Cache-Dauer von wenigen Minuten einstellen.

**Änderungen bei essen-bestellen.com erscheinen nicht sofort.** Im verbundenen Betrieb wird höchstens alle
fünf Minuten neu abgerufen. Bei einer Störung bleibt die zuletzt geladene Karte stehen.

**Der Schlüssel wird abgelehnt.** Er muss mit `eb_` beginnen und vollständig kopiert sein. Wurde im Konto ein
neuer Schlüssel erzeugt, gilt der alte nicht mehr.

**Wer ist für die Allergen-Angaben verantwortlich?** Der Betreiber der Website. Die Erweiterung zeigt an, was
eingetragen wurde.

Klick-für-Klick-Anleitung mit einem Bild je Schritt: https://essen-bestellen.com/eigene-website/contao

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

Die Texte in `dev/testdaten.sql` sind so kodiert, wie Contao 5 sie speichert. Contao 6 speichert Eingaben
unkodiert; dort die Testdaten über die Verwaltung anlegen.
