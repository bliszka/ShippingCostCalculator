<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\IsDayOfWeek;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\DayOfWeek;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;

/**
 * @extends AbstractHalfPriceShippingRule<ContextPayloadInterface>
 */
final class FridayOffShippingRule extends AbstractHalfPriceShippingRule
{
    public function ruleId(): RuleId
    {
        return RuleId::fromString('shipping.cost.friday-off');
    }

    public static function priority(): int
    {
        return 226;
    }

    public function isApplicable(ContextInterface $context): bool
    {
        $spec = IsDayOfWeek::create(DayOfWeek::Friday);

        return $spec->isSatisfiedBy($context);
    }
}
