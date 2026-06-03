<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\Contract\ShippingCostRuleInterface;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use PHPUnit\Framework\TestCase;

/**
 * @phpstan-require-extends TestCase
 */
trait ShippingRuleAssertionTrait
{
    /**
     * @param ShippingCostRuleInterface<ContextPayloadInterface> $rule
     */
    public function assertShippingRuleId(ShippingCostRuleInterface $rule, RuleId $ruleId): void
    {
        $this->assertTrue(
            $rule->ruleId()->equals($ruleId)
        );
    }
}
