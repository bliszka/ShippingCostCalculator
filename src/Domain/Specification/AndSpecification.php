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
final class AndSpecification extends AbstractCompositeSpecification
{
    /**
     * @var array<CompositeSpecificationInterface<TPayload>>
     */
    protected array $specifications = [];

    /**
     * @param CompositeSpecificationInterface<TPayload> ...$specifications
     *
     * @return void
     */
    private function __construct(
        CompositeSpecificationInterface ...$specifications,
    ) {
        $this->specifications = $specifications;
    }

    /**
     * @template T of ContextPayloadInterface
     *
     * @param CompositeSpecificationInterface<T> ...$specifications
     *
     * @return static<T>
     */
    public static function create(CompositeSpecificationInterface ...$specifications): static
    {
        return new static(...$specifications);
    }

    public function isSatisfiedBy(ContextInterface $context): bool
    {
        foreach ($this->specifications as $specification) {
            if (!$specification->isSatisfiedBy($context)) {
                return false;
            }
        }

        return true;
    }
}
