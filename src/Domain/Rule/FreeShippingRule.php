<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\Contract\ShippingCostRuleInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\CompositeSpecificationInterface;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Money\Money;

/**
 * @implements ShippingCostRuleInterface<ContextPayloadInterface>
 */
final class FreeShippingRule implements ShippingCostRuleInterface
{
    /**
     * @param CompositeSpecificationInterface<ContextPayloadInterface> $ruleSpecification
     */
    public function __construct(private CompositeSpecificationInterface $ruleSpecification)
    {
    }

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
        return $this->ruleSpecification->isSatisfiedBy($context);
    }

    public function calculate(ContextInterface $context): Money
    {
        return Money::PLN(0);
    }
}
