<?php

namespace Filafly\Icons\FontAwesome\Enums;

use Filafly\Icons\Contracts\StyleEnum;

/**
 * The Font Awesome Free styles. Light, thin, duotone and sharp are Pro only.
 */
enum FontAwesomeStyle: string implements StyleEnum
{
    case Solid = '-solid';
    case Regular = '-regular';

    public function getStyleName(): string
    {
        return match ($this) {
            self::Solid => 'solid',
            self::Regular => 'regular',
        };
    }

    public function getEnumSuffix(): string
    {
        return match ($this) {
            self::Solid => 'Solid',
            self::Regular => 'Regular',
        };
    }

    public static function getStyleNames(): array
    {
        return ['solid', 'regular'];
    }

    /** Also accepts the 1.x names, classicSolid and classicRegular. */
    public static function fromStyleName(string $styleName): ?self
    {
        return match (strtolower($styleName)) {
            'solid', 'classicsolid' => self::Solid,
            'regular', 'classicregular' => self::Regular,
            default => null,
        };
    }
}
