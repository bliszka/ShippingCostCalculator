<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\CompositeSpecificationInterface;

/**
 * @template TPayload of ContextPayloadInterface
 *
 * @implements CompositeSpecificationInterface<TPayload>
 */
abstract class AbstractCompositeSpecification implements CompositeSpecificationInterface
{
    public function and(CompositeSpecificationInterface $other): CompositeSpecificationInterface
    {
        return AndSpecification::create($this, $other);
    }

    public function or(CompositeSpecificationInterface $other): CompositeSpecificationInterface
    {
        return OrSpecification::create($this, $other);
    }

    public function not(): CompositeSpecificationInterface
    {
        return NotSpecification::create($this);
    }
}
