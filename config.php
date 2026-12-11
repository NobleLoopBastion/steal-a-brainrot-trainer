<?php
declare(strict_types=1);

final class Cfg_Steal
{
    public const BUILD = 'rt4p-4f52e6';
    private const SCORES = ["core" => 4, "utils" => 8, "misc" => 6];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// hgjp-0d48
