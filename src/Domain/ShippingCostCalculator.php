<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\Contract\ShippingCostRuleInterface;
use Money\Money;

final class ShippingCostCalculator
{
    /**
     * @param ContextInterface<ContextPayloadInterface>                 $shippingContext
     * @param array<ShippingCostRuleInterface<ContextPayloadInterface>> $shippingRules
     */
    public function calculate(
        ContextInterface $shippingContext,
        array $shippingRules,
    ): Money {
        foreach ($shippingRules as $rule) {
            if ($rule->isApplicable($shippingContext)) {
                $shippingCost = $rule->calculate($shippingContext);

                $shippingContext = $shippingContext->withAppliedRule($rule->ruleId(), $shippingCost);
            }
        }

        return $shippingContext->shippingCost();
    }
}
