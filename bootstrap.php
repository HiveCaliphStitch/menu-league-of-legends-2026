<?php
declare(strict_types=1);

final class Cfg_Menu
{
    public const BUILD = 'h4xr-fff167';
    private const SCORES = ["core" => 5, "utils" => 9, "misc" => 6];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// w8m6-b729
