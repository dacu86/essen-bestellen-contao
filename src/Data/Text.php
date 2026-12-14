<?php

declare(strict_types=1);

namespace EssenBestellen\SpeisekarteBundle\Data;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\StringUtil;

final class Text
{
    /** Contao 5 stores input with encoded special characters, Contao 6 stores it as typed. Returns the typed text. */
    public static function plain(mixed $value): string
    {
        $value = (string) $value;

        return version_compare(ContaoCoreBundle::getVersion(), '6.0', '<') ? StringUtil::revertInputEncoding($value) : $value;
    }
}
