<?php
declare(strict_types=1);

final class Cfg_Menu
{
    public const BUILD = 'h4xr-fff167';
    private const SCORES = ["core" => 8, "utils" => 4, "misc" => 8];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// n3kv-6697
