<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;

/**
 * @template TPayload of object
 *
 * @extends AbstractCompositeSpecification<TPayload>
 */
final class AlwaysTrueSpecification extends AbstractCompositeSpecification
{
    public function isSatisfiedBy(ContextInterface $context): bool
    {
        return true;
    }
}
