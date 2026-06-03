<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\HalfPriceUSAShippingRule;
use Bliszka\ShippingCostCalculator\Domain\Specification\AndSpecification;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\IsCountry;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\MoneyOver;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Country;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Money\Money;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(HalfPriceUSAShippingRule::class)]
#[UsesClass(RuleId::class)]
#[UsesClass(Country::class)]
#[UsesClass(MoneyOver::class)]
#[UsesClass(IsCountry::class)]
#[UsesClass(AndSpecification::class)]
final class HalfPriceUSAShippingRuleTest extends TestCase
{
    use ShippingRuleAssertionTrait;

    #[Test]
    public function itReturnRuleName(): void
    {
        $this->assertShippingRuleId(
            new HalfPriceUSAShippingRule(Money::PLN('40000')),
            RuleId::fromString('shipping.cost.friday-off')
        );
    }

    #[Test]
    public function itShouldReturnTrueWhenConditionSatisfied(): void
    {
        $rule = new HalfPriceUSAShippingRule(Money::PLN('40000'));

        $context = $this->createShippingContext(
            Money::PLN('45000'),
            Country::fromString('USA')
        );

        $this->assertTrue($rule->isApplicable($context));
    }

    /**
     * @return ContextInterface<ContextPayloadInterface>
     */
    private function createShippingContext(Money $orderValue, Country $shippingCountry): ContextInterface
    {
        $payload = $this->createStub(ContextPayloadInterface::class);
        $payload
          ->method('orderValue')
          ->willReturn($orderValue)
        ;

        $payload
          ->method('shippingCountry')
          ->willReturn($shippingCountry)
        ;
        $contextStub = $this->createStub(ContextInterface::class);

        $contextStub
          ->method('payload')
          ->willReturn($payload)
        ;

        return $contextStub;
    }
}

