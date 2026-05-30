<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\ValueObject;

use BcMath\Number;

final readonly class Weight
{
    private function __construct(
        private Number $value,
        private WeightUnit $unit,
    ) {
    }

    /**
     * @param numeric-string $value
     */
    public static function fromString(string $value, WeightUnit $unit): static
    {
        return new static(new Number($value), $unit);
    }

    public function greaterThan(Weight $compare): bool
    {
        return 1 === $this->toBaseUnit()->compare($compare->toBaseUnit());
    }

    public function equal(Weight $compare): bool
    {
        return 0 === $this->toBaseUnit()->compare($compare->toBaseUnit());
    }

    private function toBaseUnit(): Number
    {
        return $this->value->mul($this->unit->toBaseUnitMultiplier());
    }
}
