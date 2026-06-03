<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Fixtures\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\AbstractHalfPriceShippingRule;
use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\CompositeSpecificationInterface;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;

/**
 * @extends AbstractHalfPriceShippingRule<ContextPayloadInterface>
 */
final class StubHalfPriceShippingRule extends AbstractHalfPriceShippingRule
{
    public function ruleId(): RuleId
    {
        return RuleId::fromString('stub.shipping.rule');
    }

    /**
     * @param CompositeSpecificationInterface<ContextPayloadInterface> $ruleSpec
     */
    public function __construct(private CompositeSpecificationInterface $ruleSpec)
    {
    }

    public static function priority(): int
    {
        return 1;
    }

    public function isApplicable(ContextInterface $context): bool
    {
        return $this->ruleSpec->isSatisfiedBy($context);
    }
}
