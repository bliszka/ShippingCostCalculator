<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\ValueObject;

final readonly class Country implements \Stringable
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

    public function __toString(): string
    {
        return $this->value;
    }
}
