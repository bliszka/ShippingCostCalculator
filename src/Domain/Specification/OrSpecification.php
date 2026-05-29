<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification;

use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\CompositeSpecificationInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\ContextInterface;

final class OrSpecification extends AbstractCompositeSpecification
{
    /** @var array<CompositeSpecificationInterface> */
    private array $specifications = [];

    public function __construct(
        CompositeSpecificationInterface ...$specifications,
    ) {
        $this->specifications = $specifications;
    }

    public function isSatisfiedBy(ContextInterface $context): bool
    {
        foreach ($this->specifications as $specification) {
            if ($specification->isSatisfiedBy($context)) {
                return true;
            }
        }

        return false;
    }
}
