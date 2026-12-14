<?php

declare(strict_types=1);

use Contao\DataContainer;
use Contao\DC_Table;

$GLOBALS['TL_DCA']['tl_ebsk_category'] = [
    'config' => [
        'dataContainer' => DC_Table::class,
        'ptable' => 'tl_ebsk_menu',
        'ctable' => ['tl_ebsk_dish'],
        'enableVersioning' => true,
        // No separate create/update/delete rights per user group: access to the module is enough.
        'permissions' => [],
        'sql' => ['keys' => ['id' => 'primary', 'pid,published,sorting' => 'index']],
    ],
    'list' => [
        'sorting' => ['mode' => DataContainer::MODE_PARENT, 'fields' => ['sorting'], 'headerFields' => ['title', 'mode'], 'panelLayout' => 'search,limit'],
        'label' => ['fields' => ['title'], 'format' => '%s'],
        'operations' => ['edit', 'children', 'copy', 'cut', 'delete', 'toggle', 'show'],
    ],
    'palettes' => ['default' => '{title_legend},title;{publish_legend},published'],
    'fields' => [
        'id' => ['sql' => 'int(10) unsigned NOT NULL auto_increment'],
        'pid' => ['foreignKey' => 'tl_ebsk_menu.title', 'sql' => 'int(10) unsigned NOT NULL default 0', 'relation' => ['type' => 'belongsTo', 'load' => 'lazy']],
        'sorting' => ['sql' => 'int(10) unsigned NOT NULL default 0'],
        'tstamp' => ['sql' => 'int(10) unsigned NOT NULL default 0'],
        'title' => ['search' => true, 'inputType' => 'text', 'eval' => ['mandatory' => true, 'maxlength' => 80, 'tl_class' => 'w50'], 'sql' => "varchar(80) NOT NULL default ''"],
        'published' => ['toggle' => true, 'inputType' => 'checkbox', 'eval' => ['doNotCopy' => false], 'sql' => ['type' => 'boolean', 'default' => true]],
    ],
];

// Whoever may open the module may maintain the menu, without ticking every field in the user group.
foreach ($GLOBALS['TL_DCA']['tl_ebsk_category']['fields'] as $name => &$field) {
    if (isset($field['inputType']) && !\in_array($name, [], true)) {
        $field['exclude'] = false;
    }
}
unset($field);
