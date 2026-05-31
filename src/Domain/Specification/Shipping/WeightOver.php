<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification\Shipping;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\AbstractCompositeSpecification;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Weight;

/**
 * @extends AbstractCompositeSpecification<ContextPayloadInterface>
 */
final class WeightOver extends AbstractCompositeSpecification
{
    private function __construct(private Weight $weight)
    {
    }

    public static function create(Weight $weight): self
    {
        return new self($weight);
    }

    public function isSatisfiedBy(ContextInterface $context): bool
    {
        $payload = $context->payload();

        return $payload->orderWeight()->greaterThan($this->weight);
    }
}
