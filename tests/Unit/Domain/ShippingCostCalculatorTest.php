<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\Contract\ShippingCostRuleInterface;
use Bliszka\ShippingCostCalculator\Domain\ShippingCostCalculator;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Money\Money;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ShippingCostCalculator::class)]
#[UsesClass(RuleId::class)]
final class ShippingCostCalculatorTest extends TestCase
{
    #[Test]
    public function itShoulApplyApplicableRules(): void
    {
        $ruleId = RuleId::fromString('mock.rule.one');
        $shippingCost = Money::PLN('1000');

        $applicableRule = $this->createMock(ShippingCostRuleInterface::class);
        $applicableRule
            ->expects($this->once())
            ->method('ruleId')
            ->willReturn($ruleId)
        ;
        $applicableRule
            ->expects($this->once())
            ->method('isApplicable')
            ->willReturn(true)
        ;

        $applicableRule
            ->expects($this->once())
            ->method('calculate')
            ->willReturn($shippingCost)
        ;

        $context = $this->createMock(ContextInterface::class);
        $context
            ->expects($this->once())
            ->method('withAppliedRule')
            ->with($ruleId, $shippingCost)
            ->willReturn($context)
        ;

        $context
            ->expects($this->once())
            ->method('shippingCost')
            ->willReturn($shippingCost)
        ;

        $calculator = new ShippingCostCalculator();

        $shippingCost = $calculator->calculate(
            $context,
            [
                $applicableRule,
            ]
        );
    }

    #[Test]
    public function itShouldSkipNonApplicableRules(): void
    {
        $ruleId = RuleId::fromString('mock.rule.one');
        $shippingCost = Money::PLN('1000');

        $nonApplicableRule = $this->createMock(ShippingCostRuleInterface::class);
        $nonApplicableRule
          ->method('ruleId')
          ->willReturn($ruleId)
        ;
        $nonApplicableRule
            ->expects($this->once())
            ->method('isApplicable')
            ->willReturn(false)
        ;

        $nonApplicableRule
            ->expects($this->never())
            ->method('calculate')
        ;

        $context = $this->createMock(ContextInterface::class);

        $context
            ->expects($this->once())
            ->method('shippingCost')
            ->willReturn($shippingCost)
        ;

        $calculator = new ShippingCostCalculator();

        $shippingCost = $calculator->calculate(
            $context,
            [
                $nonApplicableRule,
            ]
        );
    }
}
