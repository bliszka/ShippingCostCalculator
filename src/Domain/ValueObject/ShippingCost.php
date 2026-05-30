<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\ValueObject;

use BcMath\Number;

final readonly class ShippingCost
{
    private function __construct(private Number $value)
    {
    }

    /**
     * @param numeric-string $value
     */
    public static function fromString(string $value): static
    {
        return new static(new Number($value));
    }

    public function equals(self $compareValue): bool
    {
        return 0 === $this->value->compare($compareValue->value);
    }

    public function isGreaterThan(self $comparedValue): bool
    {
        return 1 === $this->value->compare($comparedValue->value);
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }
}
