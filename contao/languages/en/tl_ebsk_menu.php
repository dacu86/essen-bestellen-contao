<?php

declare(strict_types=1);

$l = &$GLOBALS['TL_LANG']['tl_ebsk_menu'];
$l['title_legend'] = 'Menu';
$l['address_legend'] = 'Restaurant';
$l['order_legend'] = 'Online ordering';
$l['hours_legend'] = 'Opening hours';
$l['connect_legend'] = 'Connection to essen-bestellen.com';
$l['display_legend'] = 'Display';
$l['modes'] = ['local' => 'Maintain here in Contao', 'connected' => 'Take over from essen-bestellen.com'];
$l['title'] = ['Title', 'Internal name, for example the name of the restaurant.'];
$l['mode'] = ['Where does the menu come from?', 'Stand-alone: dishes and opening hours are maintained here. Connected: menu, hours and reviews come from essen-bestellen.com automatically.'];
$l['apiKey'] = ['Key', 'You find the key at essen-bestellen.com under “Eigene Website”. It starts with eb_.'];
$l['name'] = ['Name of the restaurant', 'Used in the data for search engines. Empty = title.'];
$l['phone'] = ['Phone', ''];
$l['street'] = ['Street and number', ''];
$l['zip'] = ['Postal code', ''];
$l['city'] = ['City', ''];
$l['orderUrl'] = ['Link to online ordering', 'If there already is an ordering page: its full address. Order buttons appear then.'];
foreach (['Mo' => 'Monday', 'Di' => 'Tuesday', 'Mi' => 'Wednesday', 'Do' => 'Thursday', 'Fr' => 'Friday', 'Sa' => 'Saturday', 'So' => 'Sunday'] as $k => $day) {
    $l['hours'.$k] = [$day, 'For example 11:30-14:30, 17-22. Empty = closed.'];
}
$l['special'] = ['Different days', 'One line per day, for example “24.12.2026: 11-14” or “25.12.2026: closed”.'];
$l['holidayFrom'] = ['Holidays from', 'First day of the company holidays.'];
$l['holidayTo'] = ['Holidays until', 'Last day of the company holidays.'];
$l['schemaOrg'] = ['Output data for search engines', 'Menu and opening hours as structured data (schema.org).'];
$l['color'] = ['Accent colour', 'Colour of buttons and filters. Empty = default or the colour from essen-bestellen.com.'];
$l['remoteTime'] = ['Last loaded', ''];
$l['remoteError'] = ['Last error', ''];
$l['transferTime'] = ['Enquiry sent', ''];
$l['new'] = ['New menu', 'Create a new menu'];
$l['edit'] = 'Edit the settings of menu ID %s';
$l['children'] = 'Edit categories and dishes of menu ID %s';
$l['copy'] = 'Duplicate menu ID %s';
$l['delete'] = 'Delete menu ID %s';
$l['show'] = 'Show the details of menu ID %s';
$l['transfer'] = 'Ask for online ordering and send the menu along';
