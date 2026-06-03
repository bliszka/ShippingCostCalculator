<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ShippingContext;
use Bliszka\ShippingCostCalculator\Domain\Rule\WeightOverShippingRule;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\WeightOver;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Weight;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\WeightUnit;
use Money\Money;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(WeightOverShippingRule::class)]
#[UsesClass(ShippingContext::class)]
#[UsesClass(Weight::class)]
#[UsesClass(WeightUnit::class)]
#[UsesClass(WeightOver::class)]
#[UsesClass(RuleId::class)]
final class WeightOverShippingRuleTest extends TestCase
{
    use ShippingRuleAssertionTrait;

    #[Test]
    public function itReturnRuleName(): void
    {
        $shippingRule = new WeightOverShippingRule(
            Weight::fromString('5', WeightUnit::Kilogram),
            Weight::fromString('1', WeightUnit::Kilogram),
            Money::PLN('300')
        );

        $this->assertShippingRuleId(
            $shippingRule,
            RuleId::fromString('shipping.weight.rule')
        );
    }

    #[Test]
    public function itReturnTrueWhenWeightIsOverLimit(): void
    {
        $shippingRule = new WeightOverShippingRule(
            Weight::fromString('5', WeightUnit::Kilogram),
            Weight::fromString('1', WeightUnit::Kilogram),
            Money::PLN('300')
        );

        $contextPaylod = $this->createStub(ContextPayloadInterface::class);
        $contextPaylod
            ->method('orderWeight')
            ->willReturn(Weight::fromString('10.3', WeightUnit::Kilogram))
        ;

        $shippingContext = $this->createShippingContext(
            Weight::fromString('10.3', WeightUnit::Kilogram),
            Money::PLN('1000')
        );

        $this->assertTrue($shippingRule->isApplicable($shippingContext));
    }

    #[Test]
    public function itReturnFalseWhenWeightBelowLimit(): void
    {
        $shippingRule = new WeightOverShippingRule(
            Weight::fromString('5', WeightUnit::Kilogram),
            Weight::fromString('1', WeightUnit::Kilogram),
            Money::PLN('300')
        );

        $shippingContext = $this->createShippingContext(
            Weight::fromString('4.99', WeightUnit::Kilogram),
            Money::PLN('1000')
        );

        $this->assertFalse($shippingRule->isApplicable($shippingContext));
    }

    #[Test]
    public function itReturnFalseWhenWeightEqualsLimit(): void
    {
        $shippingRule = new WeightOverShippingRule(
            Weight::fromString('5', WeightUnit::Kilogram),
            Weight::fromString('1', WeightUnit::Kilogram),
            Money::PLN('300')
        );

        $shippingContext = $this->createShippingContext(
            Weight::fromString('4.99', WeightUnit::Kilogram),
            Money::PLN(10)
        );
        $this->assertFalse($shippingRule->isApplicable($shippingContext));
    }

    #[Test]
    public function itCalculateCorrectCostForWeightOverLimit(): void
    {
        $shippingRule = new WeightOverShippingRule(
            Weight::fromString('5', WeightUnit::Kilogram),
            Weight::fromString('1', WeightUnit::Kilogram),
            Money::PLN('300')
        );

        $shippingContext = $this->createShippingContext(
            Weight::fromString('10.3', WeightUnit::Kilogram),
            Money::PLN('1000')
        );
        $calculatedCost = $shippingRule->calculate($shippingContext);

        $this->assertTrue($calculatedCost->equals(Money::PLN('2800')));
    }

    private function createShippingContext(Weight $orderWeight, Money $currentShippingCost): ShippingContext
    {
        $contextPaylod = $this->createStub(ContextPayloadInterface::class);
        $contextPaylod
          ->method('orderWeight')
          ->willReturn($orderWeight)
        ;

        return ShippingContext::create(
            $contextPaylod,
            [],
            $currentShippingCost
        );
    }
}
