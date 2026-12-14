<?php

declare(strict_types=1);

$l = &$GLOBALS['TL_LANG']['tl_ebsk_menu'];
$l['title_legend'] = 'Speisekarte';
$l['address_legend'] = 'Restaurant';
$l['order_legend'] = 'Online-Bestellung';
$l['hours_legend'] = 'Öffnungszeiten';
$l['connect_legend'] = 'Verbindung zu essen-bestellen.com';
$l['display_legend'] = 'Darstellung';
$l['modes'] = ['local' => 'Hier in Contao pflegen', 'connected' => 'Von essen-bestellen.com übernehmen'];
$l['title'] = ['Bezeichnung', 'Interner Name, zum Beispiel der Name des Restaurants.'];
$l['mode'] = ['Woher kommt die Speisekarte?', 'Eigenständig: Gerichte und Öffnungszeiten werden hier gepflegt. Verbunden: Karte, Zeiten und Bewertungen kommen automatisch von essen-bestellen.com.'];
$l['apiKey'] = ['Schlüssel', 'Den Schlüssel finden Sie bei essen-bestellen.com unter „Eigene Website“. Er beginnt mit eb_.'];
$l['name'] = ['Name des Restaurants', 'Erscheint in den Angaben für Suchmaschinen. Leer = Bezeichnung.'];
$l['phone'] = ['Telefon', ''];
$l['street'] = ['Straße und Hausnummer', ''];
$l['zip'] = ['PLZ', ''];
$l['city'] = ['Ort', ''];
$l['orderUrl'] = ['Link zur Online-Bestellung', 'Falls es schon eine Bestellseite gibt: die vollständige Adresse. Dann erscheinen Bestellknöpfe.'];
foreach (['Mo' => 'Montag', 'Di' => 'Dienstag', 'Mi' => 'Mittwoch', 'Do' => 'Donnerstag', 'Fr' => 'Freitag', 'Sa' => 'Samstag', 'So' => 'Sonntag'] as $k => $day) {
    $l['hours'.$k] = [$day, 'Zum Beispiel 11:30-14:30, 17-22. Leer = geschlossen.'];
}
$l['special'] = ['Abweichende Tage', 'Eine Zeile je Tag, zum Beispiel „24.12.2026: 11-14“ oder „25.12.2026: geschlossen“.'];
$l['holidayFrom'] = ['Betriebsferien von', 'Erster Tag der Betriebsferien.'];
$l['holidayTo'] = ['Betriebsferien bis', 'Letzter Tag der Betriebsferien.'];
$l['schemaOrg'] = ['Angaben für Suchmaschinen ausgeben', 'Speisekarte und Öffnungszeiten als strukturierte Daten (schema.org).'];
$l['color'] = ['Akzentfarbe', 'Farbe für Knöpfe und Filter. Leer = Standard bzw. die Farbe von essen-bestellen.com.'];
$l['remoteTime'] = ['Zuletzt geladen', ''];
$l['remoteError'] = ['Letzter Fehler', ''];
$l['transferTime'] = ['Anfrage gesendet', ''];
$l['new'] = ['Neue Speisekarte', 'Eine neue Speisekarte anlegen'];
$l['edit'] = 'Einstellungen der Speisekarte ID %s bearbeiten';
$l['children'] = 'Kategorien und Gerichte der Speisekarte ID %s bearbeiten';
$l['copy'] = 'Speisekarte ID %s duplizieren';
$l['delete'] = 'Speisekarte ID %s löschen';
$l['show'] = 'Details der Speisekarte ID %s anzeigen';
$l['transfer'] = 'Online-Bestellung anfragen und Speisekarte mitschicken';
