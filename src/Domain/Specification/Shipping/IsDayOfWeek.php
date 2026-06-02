<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Specification\Shipping;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\AbstractCompositeSpecification;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\DayOfWeek;

/**
 * @extends AbstractCompositeSpecification<ContextPayloadInterface>
 */
final class IsDayOfWeek extends AbstractCompositeSpecification
{
    private function __construct(private DayOfWeek $dayOfWeek)
    {
    }

    public static function create(DayOfWeek $dayOfWeek): self
    {
        return new self($dayOfWeek);
    }

    public function isSatisfiedBy(ContextInterface $context): bool
    {
        $payload = $context->payload();

        $orderDayOfWeek = $payload->orderData()->format('l');

        return $this->dayOfWeek->value === $orderDayOfWeek;
    }
}
