<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification;

use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\CompositeSpecificationInterface;

abstract class AbstractCompositeSpecification implements CompositeSpecificationInterface
{
    public function and(CompositeSpecificationInterface $other): CompositeSpecificationInterface
    {
        return new AndSpecification($this, $other);
    }

    public function or(CompositeSpecificationInterface $other): CompositeSpecificationInterface
    {
        return new OrSpecification($this, $other);
    }

    public function not(CompositeSpecificationInterface $other): CompositeSpecificationInterface
    {
        return new NotSpecification($other);
    }
}
