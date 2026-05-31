<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification\Shipping;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\AbstractCompositeSpecification;
use Money\Money;

/**
 * @extends AbstractCompositeSpecification<ContextPayloadInterface>
 */
final class MoneyOver extends AbstractCompositeSpecification
{
    private function __construct(private Money $value)
    {
    }

    public static function create(Money $value): self
    {
        return new self($value);
    }

    public function isSatisfiedBy(ContextInterface $context): bool
    {
        $payload = $context->payload();

        return $payload->orderValue()->greaterThan($this->value);
    }
}
