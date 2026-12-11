<?php
declare(strict_types=1);

final class Cfg_Ran
{
    public const BUILD = '5fwm-eaa0e5';
    private const SCORES = ["core" => 5, "utils" => 2, "misc" => 1];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// vwak-9228
