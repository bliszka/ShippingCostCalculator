<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification\Shipping;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\AbstractCompositeSpecification;

/**
 * @template TPayload of ContextPayloadInterface
 *
 * @extends AbstractCompositeSpecification<TPayload>
 */
final class AlwaysTrue extends AbstractCompositeSpecification
{
    private function __construct()
    {
    }

    public static function create(): static
    {
        return new static();
    }

    public function isSatisfiedBy(ContextInterface $context): bool
    {
        return true;
    }
}
