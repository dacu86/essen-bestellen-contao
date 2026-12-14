<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Data;

/** Fixed lists, keyed by the German word that essen-bestellen.com stores. Translations: contao/languages. */
final class Lists
{
    public const DAYS = ['mo', 'di', 'mi', 'do', 'fr', 'sa', 'so'];

    /** The 14 allergens that must be declared. */
    public const ALLERGENS = ['Gluten', 'Krebstiere', 'Eier', 'Fisch', 'Erdnüsse', 'Soja', 'Milch', 'Schalenfrüchte', 'Sellerie', 'Senf', 'Sesam', 'Sulfite', 'Lupinen', 'Weichtiere'];

    public const ADDITIVES = ['Farbstoff', 'Konservierungsstoff', 'Antioxidationsmittel', 'Geschmacksverstärker', 'geschwefelt', 'geschwärzt', 'Phosphat', 'Süßungsmittel', 'koffeinhaltig', 'chininhaltig'];

    public const LABELS = ['vegetarisch', 'vegan', 'halal', 'scharf'];
}
