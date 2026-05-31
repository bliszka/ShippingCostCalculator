<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Context;

use Bliszka\ShippingCostCalculator\Domain\ValueObject\Country;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Weight;
use Money\Money;

interface ContextPayloadInterface
{
    public function orderData(): \DateTimeImmutable;

    public function orderWeight(): Weight;

    public function shippingCountry(): Country;

    public function orderValue(): Money;

    /** @return list<string> */
    public function orderItems(): array;
}

