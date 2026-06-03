<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Fixtures\Context;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Country;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Weight;
use Money\Money;

final class StubPayload implements ContextPayloadInterface
{
    public function __construct(
        private \DateTimeImmutable $orderData,
        private Weight $weight,
        private Country $country,
        private Money $orderValue,
    ) {
    }

    public function orderDate(): \DateTimeImmutable
    {
        return $this->orderData;
    }

    public function orderWeight(): Weight
    {
        return $this->weight;
    }

    public function shippingCountry(): Country
    {
        return $this->country;
    }

    public function orderValue(): Money
    {
        return $this->orderValue;
    }

    public function orderItems(): array
    {
        throw new \LogicException('Not Implementd');
    }
}

