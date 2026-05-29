<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification\Contract;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;

interface CompositeSpecificationInterface
{
    public function isSatisfiedBy(ContextInterface $context): bool;

    public function and(CompositeSpecificationInterface $other): CompositeSpecificationInterface;

    public function or(CompositeSpecificationInterface $other): CompositeSpecificationInterface;

    public function not(CompositeSpecificationInterface $other): CompositeSpecificationInterface;
}
