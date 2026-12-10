<?php
declare(strict_types=1);

final class Cfg_Menu
{
    public const BUILD = 'h4xr-fff167';
    private const SCORES = ["core" => 3, "utils" => 4, "misc" => 1];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// rucp-7296
