<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\Contract\ShippingCostRuleInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\IsCountry;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\MoneyOver;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Country;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Money\Money;

/**
 * TODO: Depnding on need the specification definition can be extracted
 * outside of the class and passed as parameter.
 *
 * @implements ShippingCostRuleInterface<ContextPayloadInterface>
 */
final class FreeShippingRule implements ShippingCostRuleInterface
{
    public function ruleId(): RuleId
    {
        return RuleId::fromString('shipping.cost.order-value.rule');
    }

    public static function priority(): int
    {
        return 254;
    }

    public function isApplicable(ContextInterface $context): bool
    {
        $USA = Country::fromString('USA');

        $spec = MoneyOver::create(Money::PLN(40000))
                ->and(IsCountry::create($USA)->not())
        ;

        return $spec->isSatisfiedBy($context);
    }

    public function calculate(ContextInterface $context): Money
    {
        return Money::PLN(0);
    }
}
