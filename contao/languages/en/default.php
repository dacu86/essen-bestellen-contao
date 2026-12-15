<?php

declare(strict_types=1);

$GLOBALS['TL_LANG']['CTE']['essen_bestellen'] = 'Restaurant';
$GLOBALS['TL_LANG']['CTE']['ebsk_menu'] = ['Menu', 'Shows the menu with prices, allergens and labels.'];
$GLOBALS['TL_LANG']['CTE']['ebsk_hours'] = ['Opening hours', 'Shows the opening hours and whether the restaurant is open right now.'];
$GLOBALS['TL_LANG']['CTE']['ebsk_button'] = ['Order button', 'Button that leads to the online ordering page.'];
$GLOBALS['TL_LANG']['CTE']['ebsk_reviews'] = ['Reviews', 'Shows reviews from guests who ordered via essen-bestellen.com.'];

$GLOBALS['TL_LANG']['EBSK'] = [
    'menu' => 'Menu',
    'all' => 'All',
    'filterDishes' => 'Filter dishes',
    'categories' => 'Menu categories',
    'only' => 'Only %s',
    'symbolicImage' => 'Symbolic image',
    'soldOut' => 'Sold out today',
    'choices' => 'Extras and options',
    'extras' => 'Extras',
    'from' => 'from %s',
    'allergensList' => 'Allergens: %s',
    'additivesList' => 'Additives: %s',
    'orderOnline' => 'Order online',
    'openNow' => 'Open now',
    'closedNow' => 'Closed now',
    'closed' => 'Closed',
    'opensToday' => 'opens today at %s',
    'opensTomorrow' => 'opens tomorrow at %s',
    'opensOn' => 'opens on %1$s at %2$s',
    'holiday' => 'Closed for holidays from %1$s to %2$s.',
    'differentHours' => 'Different hours',
    'stars' => '%d out of 5 stars',
    'reviewsOne' => '%1$s out of 5 – %2$d review',
    'reviewsMany' => '%1$s out of 5 – %2$d reviews',
    'labels' => ['vegetarisch' => 'Vegetarian', 'vegan' => 'Vegan', 'halal' => 'Halal', 'scharf' => 'Spicy'],
    'allergens' => ['Gluten' => 'Gluten', 'Krebstiere' => 'Crustaceans', 'Eier' => 'Eggs', 'Fisch' => 'Fish', 'Erdnüsse' => 'Peanuts', 'Soja' => 'Soy', 'Milch' => 'Milk', 'Schalenfrüchte' => 'Tree nuts', 'Sellerie' => 'Celery', 'Senf' => 'Mustard', 'Sesam' => 'Sesame', 'Sulfite' => 'Sulphites', 'Lupinen' => 'Lupin', 'Weichtiere' => 'Molluscs'],
    'additives' => ['Farbstoff' => 'Colouring', 'Konservierungsstoff' => 'Preservative', 'Antioxidationsmittel' => 'Antioxidant', 'Geschmacksverstärker' => 'Flavour enhancer', 'geschwefelt' => 'Sulphured', 'geschwärzt' => 'Blackened', 'Phosphat' => 'Phosphate', 'Süßungsmittel' => 'Sweetener', 'koffeinhaltig' => 'Contains caffeine', 'chininhaltig' => 'Contains quinine'],
    'hints' => [
        'noMenu' => 'Please choose a menu in this element.',
        'noDishes' => 'No dishes yet. Add them under “Menu” in the categories.',
        'notLoaded' => 'The menu could not be loaded from essen-bestellen.com. Please check the key under “Menu”.',
        'noHours' => 'No opening hours yet.',
        'noOrderUrl' => 'No order address yet. Connect essen-bestellen.com or enter a link under “Menu”.',
        'noReviews' => 'No reviews yet. Reviews come from orders placed via essen-bestellen.com.',
    ],
    'errors' => [
        'price' => 'Please enter a price like 8.50.',
        'variants' => 'Please enter one size with price per line, for example “Small = 6.50”.',
        'hours' => 'Please enter times like “11:30-14:30, 17-22” or leave the field empty if closed.',
        'special' => 'This line cannot be read: “%s”. Please enter it like this: 24.12.2026: 11-14',
        'keyMissing' => 'Please enter the key from essen-bestellen.com.',
        'keyRefused' => 'The key was not accepted: %s',
    ],
    'status' => [
        'connected' => 'connected to %1$s · last loaded %2$s',
        'error' => 'Error while loading: %s',
        'pending' => 'not connected yet',
        'local' => '%1$d categories, %2$d dishes',
        'soldout' => 'sold out today',
    ],
    'transfer' => [
        'operation' => 'Ask for online ordering',
        'headline' => 'Take orders on your own website',
        'intro' => 'With essen-bestellen.com your guests order directly from you – without commission per order. You get an ordering page, the order inbox for your kitchen, a view for drivers and online payment. This extension then shows the menu from there and adds order buttons.',
        'more' => 'Learn more about online ordering',
        'sent' => 'Your menu (%1$d categories, %2$d dishes), your opening hours and the restaurant address are sent along, so nobody has to type them again. Photos are not sent.',
        'name' => 'Your name',
        'email' => 'E-mail',
        'phone' => 'Phone',
        'message' => 'Message (optional)',
        'consent' => 'I agree that these details and my menu are sent to essen-bestellen.com (VersaMedia UG) to answer my enquiry.',
        'privacy' => 'Privacy policy',
        'submit' => 'Send enquiry and menu',
        'back' => 'Back',
        'ok' => 'Thank you – your enquiry and your menu have been sent. We will get in touch with you.',
        'notSent' => 'Not sent: %s',
        'needConsent' => 'Please confirm that the data may be sent to essen-bestellen.com.',
        'needContact' => 'Please enter your name, e-mail address and phone number.',
        'before' => 'An enquiry was already sent on %s.',
    ],
];
