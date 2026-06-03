<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\Contract\ShippingCostRuleInterface;
use Money\Money;

/**
 * @template TPayload of ContextPayloadInterface
 *
 * @implements ShippingCostRuleInterface<TPayload>
 */
abstract class AbstractHalfPriceShippingRule implements ShippingCostRuleInterface
{
    public function calculate(ContextInterface $context): Money
    {
        return $context->shippingCost()->multiply('0.5');
    }
}
