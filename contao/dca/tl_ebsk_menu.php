<?php

declare(strict_types=1);

use Contao\DataContainer;
use Contao\DC_Table;

$hours = static fn (string $class) => ['inputType' => 'text', 'eval' => ['maxlength' => 120, 'tl_class' => $class], 'sql' => "varchar(120) NOT NULL default ''"];

$GLOBALS['TL_DCA']['tl_ebsk_menu'] = [
    'config' => [
        'dataContainer' => DC_Table::class,
        'ctable' => ['tl_ebsk_category'],
        'enableVersioning' => true,
        // No separate create/update/delete rights per user group: access to the module is enough.
        'permissions' => [],
        'sql' => ['keys' => ['id' => 'primary']],
    ],
    'list' => [
        'sorting' => ['mode' => DataContainer::MODE_SORTED, 'fields' => ['title'], 'flag' => DataContainer::SORT_INITIAL_LETTER_ASC, 'panelLayout' => 'search,limit'],
        'label' => ['fields' => ['title'], 'format' => '%s'],
        'operations' => [
            'edit',
            'children',
            'transfer' => ['icon' => 'bundles/essenbestellenspeisekarte/transfer.svg', 'primary' => true],
            'copy',
            'delete',
            'show',
        ],
    ],
    'palettes' => [
        '__selector__' => ['mode'],
        'default' => '{title_legend},title,mode',
        'local' => '{title_legend},title,mode;{address_legend},name,phone,street,zip,city;{order_legend},orderUrl;{hours_legend},hoursMo,hoursDi,hoursMi,hoursDo,hoursFr,hoursSa,hoursSo,special,holidayFrom,holidayTo;{display_legend},schemaOrg,color',
        'connected' => '{title_legend},title,mode;{connect_legend},apiKey;{display_legend},schemaOrg,color',
    ],
    'fields' => [
        'id' => ['sql' => 'int(10) unsigned NOT NULL auto_increment'],
        'tstamp' => ['sql' => 'int(10) unsigned NOT NULL default 0'],
        'title' => ['search' => true, 'inputType' => 'text', 'eval' => ['mandatory' => true, 'maxlength' => 120, 'tl_class' => 'w50'], 'sql' => "varchar(120) NOT NULL default ''"],
        'mode' => ['inputType' => 'select', 'options' => ['local', 'connected'], 'reference' => &$GLOBALS['TL_LANG']['tl_ebsk_menu']['modes'], 'eval' => ['submitOnChange' => true, 'tl_class' => 'w50'], 'sql' => "varchar(12) NOT NULL default 'local'"],
        'apiKey' => ['inputType' => 'text', 'eval' => ['maxlength' => 80, 'tl_class' => 'long', 'doNotCopy' => true, 'hideInput' => true, 'doNotShow' => true], 'sql' => "varchar(80) NOT NULL default ''"],
        'name' => ['inputType' => 'text', 'eval' => ['maxlength' => 120, 'tl_class' => 'w50'], 'sql' => "varchar(120) NOT NULL default ''"],
        'phone' => ['inputType' => 'text', 'eval' => ['maxlength' => 40, 'rgxp' => 'phone', 'tl_class' => 'w50'], 'sql' => "varchar(40) NOT NULL default ''"],
        'street' => ['inputType' => 'text', 'eval' => ['maxlength' => 150, 'tl_class' => 'w50'], 'sql' => "varchar(150) NOT NULL default ''"],
        'zip' => ['inputType' => 'text', 'eval' => ['maxlength' => 10, 'tl_class' => 'w25'], 'sql' => "varchar(10) NOT NULL default ''"],
        'city' => ['inputType' => 'text', 'eval' => ['maxlength' => 120, 'tl_class' => 'w25'], 'sql' => "varchar(120) NOT NULL default ''"],
        'orderUrl' => ['inputType' => 'text', 'eval' => ['maxlength' => 255, 'rgxp' => 'httpurl', 'decodeEntities' => true, 'tl_class' => 'long'], 'sql' => "varchar(255) NOT NULL default ''"],
        'hoursMo' => $hours('w50 clr'),
        'hoursDi' => $hours('w50'),
        'hoursMi' => $hours('w50'),
        'hoursDo' => $hours('w50'),
        'hoursFr' => $hours('w50'),
        'hoursSa' => $hours('w50'),
        'hoursSo' => $hours('w50'),
        'special' => ['inputType' => 'textarea', 'eval' => ['style' => 'height:90px', 'tl_class' => 'clr'], 'sql' => 'text NULL'],
        'holidayFrom' => ['inputType' => 'text', 'eval' => ['rgxp' => 'date', 'datepicker' => true, 'tl_class' => 'w50 wizard'], 'sql' => "varchar(11) NOT NULL default ''"],
        'holidayTo' => ['inputType' => 'text', 'eval' => ['rgxp' => 'date', 'datepicker' => true, 'tl_class' => 'w50 wizard'], 'sql' => "varchar(11) NOT NULL default ''"],
        'schemaOrg' => ['inputType' => 'checkbox', 'eval' => ['tl_class' => 'w50 m12'], 'sql' => ['type' => 'boolean', 'default' => true]],
        'color' => ['inputType' => 'text', 'eval' => ['maxlength' => 6, 'colorpicker' => true, 'isHexColor' => true, 'decodeEntities' => true, 'tl_class' => 'w50 wizard'], 'sql' => "varchar(6) NOT NULL default ''"],
        'remoteData' => ['eval' => ['doNotCopy' => true, 'doNotShow' => true], 'sql' => 'mediumtext NULL'],
        'remoteEtag' => ['eval' => ['doNotCopy' => true, 'doNotShow' => true], 'sql' => "varchar(120) NOT NULL default ''"],
        'remoteTime' => ['eval' => ['doNotCopy' => true], 'sql' => 'int(10) unsigned NOT NULL default 0'],
        'remoteError' => ['eval' => ['doNotCopy' => true], 'sql' => "varchar(255) NOT NULL default ''"],
        'transferTime' => ['eval' => ['doNotCopy' => true], 'sql' => 'int(10) unsigned NOT NULL default 0'],
    ],
];

// Whoever may open the module may maintain the menu, without ticking every field in the user group.
// Only the source of the menu and the key stay reserved for users who were given these fields.
foreach ($GLOBALS['TL_DCA']['tl_ebsk_menu']['fields'] as $name => &$field) {
    if (isset($field['inputType']) && !\in_array($name, ['mode', 'apiKey'], true)) {
        $field['exclude'] = false;
    }
}
unset($field);
