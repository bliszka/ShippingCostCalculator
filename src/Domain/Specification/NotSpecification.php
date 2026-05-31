<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\CompositeSpecificationInterface;

/**
 * @template TPayload of ContextPayloadInterface
 *
 * @extends AbstractCompositeSpecification<TPayload>
 */
final class NotSpecification extends AbstractCompositeSpecification
{
    /**
     * @param CompositeSpecificationInterface<TPayload> $specification
     */
    private function __construct(private CompositeSpecificationInterface $specification)
    {
    }

    /**
     * @template T of ContextPayloadInterface
     *
     * @param CompositeSpecificationInterface<T> $specification
     *
     * @return static<T>
     */
    public static function create(CompositeSpecificationInterface $specification): static
    {
        return new static($specification);
    }

    public function isSatisfiedBy(ContextInterface $context): bool
    {
        return !$this->specification->isSatisfiedBy($context);
    }
}
