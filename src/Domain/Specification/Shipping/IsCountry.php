<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification\Shipping;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\AbstractCompositeSpecification;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Country;

/**
 * @extends AbstractCompositeSpecification<ContextPayloadInterface>
 */
final class IsCountry extends AbstractCompositeSpecification
{
    private function __construct(private Country $country)
    {
    }

    public static function create(Country $country): self
    {
        return new self($country);
    }

    public function isSatisfiedBy(ContextInterface $context): bool
    {
        $payload = $context->payload();

        return $payload->shippingCountry()->equals($this->country);
    }
}

