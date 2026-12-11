<?php
declare(strict_types=1);

final class Cfg_Ran
{
    public const BUILD = '5fwm-eaa0e5';
    private const SCORES = ["core" => 2, "utils" => 8, "misc" => 8];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// jczp-61fa
