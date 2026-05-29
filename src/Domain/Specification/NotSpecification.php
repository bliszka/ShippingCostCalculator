<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\CompositeSpecificationInterface;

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
