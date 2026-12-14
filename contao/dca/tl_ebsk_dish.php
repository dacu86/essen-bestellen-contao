<?php

declare(strict_types=1);

use Contao\DataContainer;
use Contao\DC_Table;
use EssenBestellen\SpeisekarteBundle\Data\Lists;

$GLOBALS['TL_DCA']['tl_ebsk_dish'] = [
    'config' => [
        'dataContainer' => DC_Table::class,
        'ptable' => 'tl_ebsk_category',
        'enableVersioning' => true,
        // No separate create/update/delete rights per user group: access to the module is enough.
        'permissions' => [],
        'sql' => ['keys' => ['id' => 'primary', 'pid,published,sorting' => 'index']],
    ],
    'list' => [
        'sorting' => ['mode' => DataContainer::MODE_PARENT, 'fields' => ['sorting'], 'headerFields' => ['title'], 'panelLayout' => 'search,limit'],
        'label' => ['fields' => ['title'], 'format' => '%s'],
        'operations' => ['edit', 'copy', 'cut', 'delete', 'toggle', 'show'],
    ],
    'palettes' => ['default' => '{title_legend},title,price,description,variants;{allergen_legend},allergens,additives,notes,labels;{image_legend},image;{publish_legend},soldout,published'],
    'fields' => [
        'id' => ['sql' => 'int(10) unsigned NOT NULL auto_increment'],
        'pid' => ['foreignKey' => 'tl_ebsk_category.title', 'sql' => 'int(10) unsigned NOT NULL default 0', 'relation' => ['type' => 'belongsTo', 'load' => 'lazy']],
        'sorting' => ['sql' => 'int(10) unsigned NOT NULL default 0'],
        'tstamp' => ['sql' => 'int(10) unsigned NOT NULL default 0'],
        'title' => ['search' => true, 'inputType' => 'text', 'eval' => ['mandatory' => true, 'maxlength' => 150, 'tl_class' => 'w50'], 'sql' => "varchar(150) NOT NULL default ''"],
        'price' => ['inputType' => 'text', 'eval' => ['maxlength' => 10, 'tl_class' => 'w50'], 'sql' => 'int(10) unsigned NOT NULL default 0'],
        'description' => ['search' => true, 'inputType' => 'textarea', 'eval' => ['maxlength' => 500, 'style' => 'height:60px', 'tl_class' => 'clr'], 'sql' => 'text NULL'],
        'variants' => ['inputType' => 'textarea', 'eval' => ['style' => 'height:70px', 'tl_class' => 'clr'], 'sql' => 'text NULL'],
        'allergens' => ['inputType' => 'checkbox', 'options' => Lists::ALLERGENS, 'reference' => &$GLOBALS['TL_LANG']['EBSK']['allergens'], 'eval' => ['multiple' => true, 'tl_class' => 'w50'], 'sql' => 'blob NULL'],
        'additives' => ['inputType' => 'checkbox', 'options' => Lists::ADDITIVES, 'reference' => &$GLOBALS['TL_LANG']['EBSK']['additives'], 'eval' => ['multiple' => true, 'tl_class' => 'w50'], 'sql' => 'blob NULL'],
        'notes' => ['inputType' => 'text', 'eval' => ['maxlength' => 200, 'tl_class' => 'w50 clr'], 'sql' => "varchar(200) NOT NULL default ''"],
        'labels' => ['inputType' => 'checkbox', 'options' => Lists::LABELS, 'reference' => &$GLOBALS['TL_LANG']['EBSK']['labels'], 'eval' => ['multiple' => true, 'tl_class' => 'w50'], 'sql' => 'blob NULL'],
        'image' => ['inputType' => 'fileTree', 'eval' => ['filesOnly' => true, 'fieldType' => 'radio', 'extensions' => 'jpg,jpeg,png,webp,avif,gif', 'tl_class' => 'clr'], 'sql' => 'binary(16) NULL'],
        'soldout' => ['inputType' => 'checkbox', 'eval' => ['doNotCopy' => true, 'tl_class' => 'w50'], 'sql' => "varchar(10) NOT NULL default ''"],
        'published' => ['toggle' => true, 'inputType' => 'checkbox', 'eval' => ['tl_class' => 'w50'], 'sql' => ['type' => 'boolean', 'default' => true]],
    ],
];

// Whoever may open the module may maintain the menu, without ticking every field in the user group.
foreach ($GLOBALS['TL_DCA']['tl_ebsk_dish']['fields'] as $name => &$field) {
    if (isset($field['inputType']) && !\in_array($name, [], true)) {
        $field['exclude'] = false;
    }
}
unset($field);
