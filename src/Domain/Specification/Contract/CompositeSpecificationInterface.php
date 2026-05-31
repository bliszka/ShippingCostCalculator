<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification\Contract;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;

/**
 * @template TPayload of ContextPayloadInterface
 */
interface CompositeSpecificationInterface
{
    /**
     * @param ContextInterface<TPayload> $context
     */
    public function isSatisfiedBy(ContextInterface $context): bool;

    /**
     * @param CompositeSpecificationInterface<TPayload> $other
     *
     * @return CompositeSpecificationInterface<TPayload>
     */
    public function and(CompositeSpecificationInterface $other): CompositeSpecificationInterface;

    /**
     * @param CompositeSpecificationInterface<TPayload> $other
     *
     * @return CompositeSpecificationInterface<TPayload>
     */
    public function or(CompositeSpecificationInterface $other): CompositeSpecificationInterface;

    /**
     * @return CompositeSpecificationInterface<TPayload>
     */
    public function not(): CompositeSpecificationInterface;
}
