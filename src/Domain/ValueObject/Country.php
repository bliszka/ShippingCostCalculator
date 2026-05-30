<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\ValueObject;

final readonly class Country
{
    private function __construct(private string $value)
    {
    }

    /**
     * @param non-empty-string $value
     */
    public static function fromString(string $value): static
    {
        return new static($value);
    }

    public function equals(self $compareValue): bool
    {
        return $this->value === $compareValue->value;
    }
}

