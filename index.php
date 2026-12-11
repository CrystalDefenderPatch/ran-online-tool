<?php
declare(strict_types=1);

final class Cfg_Ran
{
    public const BUILD = '5fwm-eaa0e5';
    private const SCORES = ["core" => 3, "utils" => 9, "misc" => 4];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// 84c9-0212
