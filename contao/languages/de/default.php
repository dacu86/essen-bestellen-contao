<?php

declare(strict_types=1);

$GLOBALS['TL_LANG']['CTE']['essen_bestellen'] = 'Restaurant';
$GLOBALS['TL_LANG']['CTE']['ebsk_menu'] = ['Speisekarte', 'Zeigt die Speisekarte mit Preisen, Allergenen und Kennzeichnungen.'];
$GLOBALS['TL_LANG']['CTE']['ebsk_hours'] = ['Öffnungszeiten', 'Zeigt die Öffnungszeiten und ob gerade geöffnet ist.'];
$GLOBALS['TL_LANG']['CTE']['ebsk_button'] = ['Bestellknopf', 'Knopf, der zur Online-Bestellseite führt.'];
$GLOBALS['TL_LANG']['CTE']['ebsk_reviews'] = ['Bewertungen', 'Zeigt Bewertungen von Gästen, die über essen-bestellen.com bestellt haben.'];

$GLOBALS['TL_LANG']['EBSK'] = [
    'menu' => 'Speisekarte',
    'all' => 'Alle',
    'filterDishes' => 'Gerichte filtern',
    'categories' => 'Kategorien der Speisekarte',
    'only' => 'Nur %s',
    'symbolicImage' => 'Symbolbild',
    'soldOut' => 'Heute ausverkauft',
    'choices' => 'Extras und Auswahl',
    'extras' => 'Extras',
    'from' => 'ab %s',
    'allergensList' => 'Allergene: %s',
    'additivesList' => 'Zusatzstoffe: %s',
    'orderOnline' => 'Online bestellen',
    'openNow' => 'Jetzt geöffnet',
    'closedNow' => 'Jetzt geschlossen',
    'closed' => 'Geschlossen',
    'opensToday' => 'öffnet heute um %s Uhr',
    'opensTomorrow' => 'öffnet morgen um %s Uhr',
    'opensOn' => 'öffnet am %1$s um %2$s Uhr',
    'holiday' => 'Betriebsferien vom %1$s bis %2$s.',
    'differentHours' => 'Abweichende Öffnungszeiten',
    'stars' => '%d von 5 Sternen',
    'reviewsOne' => '%1$s von 5 – %2$d Bewertung',
    'reviewsMany' => '%1$s von 5 – %2$d Bewertungen',
    'labels' => ['vegetarisch' => 'Vegetarisch', 'vegan' => 'Vegan', 'halal' => 'Halal', 'scharf' => 'Scharf'],
    'allergens' => ['Gluten' => 'Gluten', 'Krebstiere' => 'Krebstiere', 'Eier' => 'Eier', 'Fisch' => 'Fisch', 'Erdnüsse' => 'Erdnüsse', 'Soja' => 'Soja', 'Milch' => 'Milch', 'Schalenfrüchte' => 'Schalenfrüchte', 'Sellerie' => 'Sellerie', 'Senf' => 'Senf', 'Sesam' => 'Sesam', 'Sulfite' => 'Sulfite', 'Lupinen' => 'Lupinen', 'Weichtiere' => 'Weichtiere'],
    'additives' => ['Farbstoff' => 'Farbstoff', 'Konservierungsstoff' => 'Konservierungsstoff', 'Antioxidationsmittel' => 'Antioxidationsmittel', 'Geschmacksverstärker' => 'Geschmacksverstärker', 'geschwefelt' => 'geschwefelt', 'geschwärzt' => 'geschwärzt', 'Phosphat' => 'Phosphat', 'Süßungsmittel' => 'Süßungsmittel', 'koffeinhaltig' => 'koffeinhaltig', 'chininhaltig' => 'chininhaltig'],
    'hints' => [
        'noMenu' => 'Bitte in diesem Element eine Speisekarte auswählen.',
        'noDishes' => 'Noch keine Gerichte. Sie werden unter „Speisekarte“ in den Kategorien angelegt.',
        'notLoaded' => 'Die Speisekarte konnte nicht von essen-bestellen.com geladen werden. Bitte den Schlüssel unter „Speisekarte“ prüfen.',
        'noHours' => 'Noch keine Öffnungszeiten eingetragen.',
        'noOrderUrl' => 'Noch keine Bestelladresse. Bitte essen-bestellen.com verbinden oder unter „Speisekarte“ einen Link eintragen.',
        'noReviews' => 'Noch keine Bewertungen. Bewertungen stammen aus Bestellungen über essen-bestellen.com.',
    ],
    'errors' => [
        'price' => 'Bitte einen Preis wie 8,50 eingeben.',
        'variants' => 'Bitte je Zeile eine Größe mit Preis eingeben, zum Beispiel „Klein = 6,50“.',
        'hours' => 'Bitte Zeiten wie „11:30-14:30, 17-22“ eingeben oder das Feld leer lassen, wenn geschlossen ist.',
        'special' => 'Diese Zeile ist nicht lesbar: „%s“. Bitte so eingeben: 24.12.2026: 11-14',
        'keyMissing' => 'Bitte den Schlüssel von essen-bestellen.com eintragen.',
        'keyRefused' => 'Der Schlüssel wurde nicht angenommen: %s',
    ],
    'status' => [
        'connected' => 'verbunden mit %1$s · zuletzt geladen %2$s',
        'error' => 'Fehler beim Abruf: %s',
        'pending' => 'noch nicht verbunden',
        'local' => '%1$d Kategorien, %2$d Gerichte',
        'soldout' => 'heute ausverkauft',
    ],
    'transfer' => [
        'operation' => 'Online-Bestellung anfragen',
        'headline' => 'Bestellungen auf der eigenen Website annehmen',
        'intro' => 'Mit essen-bestellen.com bestellen Ihre Gäste direkt bei Ihnen – ohne Provision je Bestellung. Dazu gehören eine Bestellseite, der Bestelleingang für die Küche, eine Ansicht für Fahrer und Online-Zahlung. Diese Erweiterung zeigt dann die Speisekarte von dort und ergänzt Bestellknöpfe.',
        'more' => 'Mehr zur Online-Bestellung',
        'sent' => 'Mitgeschickt werden Ihre Speisekarte (%1$d Kategorien, %2$d Gerichte), die Öffnungszeiten und die Adresse des Restaurants – so muss niemand etwas doppelt eintippen. Fotos werden nicht übertragen.',
        'name' => 'Ansprechpartner',
        'email' => 'E-Mail',
        'phone' => 'Telefon',
        'message' => 'Nachricht (freiwillig)',
        'consent' => 'Ich bin einverstanden, dass diese Angaben und meine Speisekarte an essen-bestellen.com (VersaMedia UG) übertragen werden, um meine Anfrage zu beantworten.',
        'privacy' => 'Datenschutzerklärung',
        'submit' => 'Anfrage und Speisekarte senden',
        'back' => 'Zurück',
        'ok' => 'Vielen Dank – Anfrage und Speisekarte sind angekommen. Wir melden uns bei Ihnen.',
        'notSent' => 'Nicht gesendet: %s',
        'needConsent' => 'Bitte bestätigen Sie, dass die Angaben an essen-bestellen.com übertragen werden dürfen.',
        'needContact' => 'Bitte Name, E-Mail-Adresse und Telefonnummer angeben.',
        'before' => 'Am %s wurde bereits eine Anfrage gesendet.',
    ],
];
