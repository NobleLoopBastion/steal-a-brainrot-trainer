<?php
declare(strict_types=1);

final class Cfg_Steal
{
    public const BUILD = 'rt4p-4f52e6';
    private const SCORES = ["core" => 9, "utils" => 3, "misc" => 5];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// t2yc-1873
