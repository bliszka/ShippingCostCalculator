<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification;

use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\CompositeSpecificationInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\ContextInterface;

final class NotSpecification extends AbstractCompositeSpecification
{
    public function __construct(private CompositeSpecificationInterface $specification)
    {
    }

    public function isSatisfiedBy(ContextInterface $context): bool
    {
        return !$this->specification->isSatisfiedBy($context);
    }
}
