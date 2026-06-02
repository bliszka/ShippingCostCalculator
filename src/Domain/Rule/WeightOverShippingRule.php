<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\Contract\ShippingCostRuleInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\WeightOver;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Weight;
use Money\Money;

/**
 * @implements ShippingCostRuleInterface<ContextPayloadInterface>
 */
final class WeightOverShippingRule implements ShippingCostRuleInterface
{
    public function __construct(
        private Weight $weightOverLimit,
        private Weight $stepSize,
        private Money $stepPrice,
    ) {
    }

    public function ruleId(): RuleId
    {
        return RuleId::fromString('shipping.weight.rule');
    }

    public static function priority(): int
    {
        return 256;
    }

    public function isApplicable(ContextInterface $context): bool
    {
        $specification = WeightOver::create($this->weightOverLimit);

        return $specification->isSatisfiedBy($context);
    }

    public function calculate(ContextInterface $context): Money
    {
        $payload = $context->payload();
        $shippingCost = $context->shippingCost();

        $differenceOverLimit = $payload
          ->orderWeight()
          ->subtract($this->weightOverLimit)
        ;

        $overLimitWeightNumber = $differenceOverLimit
          ->divide($this->stepSize)
          ->toBaseUnit()
        ;

        $overLimitFactor = $overLimitWeightNumber->round(0, \RoundingMode::AwayFromZero);
        $calculatesShipppingCost = $this->stepPrice->multiply((string) $overLimitFactor);

        return $shippingCost->add($calculatesShipppingCost);
    }
}
