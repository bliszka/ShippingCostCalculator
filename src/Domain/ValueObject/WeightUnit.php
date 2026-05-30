<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\ValueObject;

enum WeightUnit: string
{
    case Kilogram = 'kg';

    case Gram = 'g';

    /** @return numeric-string   */
    public function toBaseUnitMultiplier(): string
    {
        return match ($this) {
            self::Gram => '1',
            self::Kilogram => '1000',
        };
    }
}

