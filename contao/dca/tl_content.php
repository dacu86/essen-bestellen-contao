<?php

declare(strict_types=1);

$GLOBALS['TL_DCA']['tl_content']['palettes']['ebsk_menu'] = '{type_legend},type,headline;{ebsk_legend},ebskMenu,ebskOptions;{template_legend:hide},customTpl;{protected_legend:hide},protected;{expert_legend:hide},cssID;{invisible_legend:hide},invisible,start,stop';
$GLOBALS['TL_DCA']['tl_content']['palettes']['ebsk_hours'] = '{type_legend},type,headline;{ebsk_legend},ebskMenu,ebskStatus;{template_legend:hide},customTpl;{protected_legend:hide},protected;{expert_legend:hide},cssID;{invisible_legend:hide},invisible,start,stop';
$GLOBALS['TL_DCA']['tl_content']['palettes']['ebsk_button'] = '{type_legend},type;{ebsk_legend},ebskMenu,ebskText,ebskFloating;{template_legend:hide},customTpl;{protected_legend:hide},protected;{expert_legend:hide},cssID;{invisible_legend:hide},invisible,start,stop';
$GLOBALS['TL_DCA']['tl_content']['palettes']['ebsk_reviews'] = '{type_legend},type,headline;{ebsk_legend},ebskMenu,ebskCount;{template_legend:hide},customTpl;{protected_legend:hide},protected;{expert_legend:hide},cssID;{invisible_legend:hide},invisible,start,stop';

$GLOBALS['TL_DCA']['tl_content']['fields'] += [
    'ebskMenu' => ['inputType' => 'select', 'foreignKey' => 'tl_ebsk_menu.title', 'eval' => ['mandatory' => true, 'chosen' => true, 'tl_class' => 'w50'], 'sql' => 'int(10) unsigned NOT NULL default 0', 'relation' => ['type' => 'hasOne', 'load' => 'lazy']],
    'ebskOptions' => ['inputType' => 'checkbox', 'options' => ['images', 'filter', 'navigation', 'allergens', 'button'], 'reference' => &$GLOBALS['TL_LANG']['tl_content']['ebskOptionNames'], 'eval' => ['multiple' => true, 'tl_class' => 'clr'], 'sql' => ['type' => 'string', 'length' => 255, 'default' => serialize(['images', 'filter', 'navigation', 'allergens', 'button'])]],
    'ebskStatus' => ['inputType' => 'checkbox', 'eval' => ['tl_class' => 'w50 m12'], 'sql' => ['type' => 'boolean', 'default' => true]],
    'ebskText' => ['inputType' => 'text', 'eval' => ['maxlength' => 80, 'tl_class' => 'w50'], 'sql' => "varchar(80) NOT NULL default ''"],
    'ebskFloating' => ['inputType' => 'checkbox', 'eval' => ['tl_class' => 'w50 clr'], 'sql' => ['type' => 'boolean', 'default' => false]],
    'ebskCount' => ['inputType' => 'text', 'eval' => ['rgxp' => 'natural', 'maxval' => 10, 'tl_class' => 'w50'], 'sql' => 'smallint(5) unsigned NOT NULL default 5'],
];
