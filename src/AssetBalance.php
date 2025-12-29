<?php

namespace Patrimeo\Contracts;

use Filament\Schemas\Components\Section;

interface AssetBalance
{
    public function __construct(array $attributes);

    public function getBalance(): float;

    public static function getFields(): array;

    public static function getSettingFields(): ?Section;
}
