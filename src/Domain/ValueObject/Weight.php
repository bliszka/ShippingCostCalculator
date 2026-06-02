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
    public static function fromString(string $value, WeightUnit $unit): self
    {
        return new self(new Number($value), $unit);
    }

    public function greaterThan(Weight $compare): bool
    {
        return 1 === $this->toBaseUnit()->compare($compare->toBaseUnit());
    }

    public function equal(Weight $compare): bool
    {
        return 0 === $this->toBaseUnit()->compare($compare->toBaseUnit());
    }

    public function subtract(Weight $subtrahend): self
    {
        $subtrahendInBaseUnit = $subtrahend->toBaseUnit();
        $difference = $this->toBaseUnit()->sub($subtrahendInBaseUnit);

        return new self(
            $difference,
            WeightUnit::Gram
        );
    }

    public function divide(Weight $divisor): self
    {
        if ($divisor->equal(Weight::fromString('0', WeightUnit::Gram))) {
            throw new \InvalidArgumentException('Invalid divisor value. Cannot divide by zero');
        }
        $divisorBaseUnit = $divisor->toBaseUnit();
        $convertedBaseValue = $this->toBaseUnit();

        $value = $convertedBaseValue->div($divisorBaseUnit);

        return new self(
            $value,
            WeightUnit::Gram,
        );
    }

    public function toBaseUnit(): Number
    {
        return $this->value->mul($this->unit->toBaseUnitMultiplier());
    }
}
