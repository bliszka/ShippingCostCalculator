<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\IsCountry;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\MoneyOver;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Country;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Money\Money;

/**
 * @extends AbstractHalfPriceShippingRule<ContextPayloadInterface>
 */
class HalfPriceUSAShippingRule extends AbstractHalfPriceShippingRule
{
    public function __construct(
        private Money $orderValueOver,
    ) {
    }

    public function ruleId(): RuleId
    {
        return RuleId::fromString('shipping.cost.friday-off');
    }

    public static function priority(): int
    {
        return 236;
    }

    public function isApplicable(ContextInterface $context): bool
    {
        $USA = Country::fromString('USA');

        $spec = IsCountry::create($USA)
            ->and(MoneyOver::create($this->orderValueOver))
        ;

        return $spec->isSatisfiedBy($context);
    }
}
