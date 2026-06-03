<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\FreeShippingRule;
use Bliszka\ShippingCostCalculator\Domain\Specification\AndSpecification;
use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\CompositeSpecificationInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\NotSpecification;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\IsCountry;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\MoneyOver;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Country;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Money\Money;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(FreeShippingRule::class)]
#[UsesClass(RuleId::class)]
#[UsesClass(Country::class)]
#[UsesClass(IsCountry::class)]
#[UsesClass(MoneyOver::class)]
#[UsesClass(AndSpecification::class)]
#[UsesClass(NotSpecification::class)]
final class FreeShippingRuleTest extends TestCase
{
    use ShippingRuleAssertionTrait;

    #[Test]
    public function itReturnRuleName(): void
    {
        $this->assertShippingRuleId(
            new FreeShippingRule($this->ruleSpecification()),
            RuleId::fromString('shipping.cost.order-value.rule')
        );
    }

    #[Test]
    public function itShouldReturnTrueWhenRuleSpecificationIsFulfilled(): void
    {
        $rule = new FreeShippingRule(
            $this->ruleSpecification()
        );

        $contextStub = $this->createShippingContext(
            Money::PLN(46000),
            Country::fromString('PLN')
        );

        $this->assertTrue($rule->isApplicable($contextStub));
    }

    #[Test]
    public function itShouldReturnFalseWhenCountrIsUSA(): void
    {
        $rule = new FreeShippingRule(
            $this->ruleSpecification()
        );

        $contextStub = $this->createShippingContext(
            Money::PLN(46000),
            Country::fromString('USA')
        );

        $this->assertFalse($rule->isApplicable($contextStub));
    }

    #[Test]
    public function itShouldReturnFalseWhenOrderValueIsBelowThreshold(): void
    {
        $rule = new FreeShippingRule(
            $this->ruleSpecification()
        );

        $contextStub = $this->createShippingContext(
            Money::PLN(34000),
            Country::fromString('PLN')
        );

        $this->assertFalse($rule->isApplicable($contextStub));
    }

    #[Test]
    public function itReturnShippingCostZeroWhenRuleIsApplicable(): void
    {
        $rule = new FreeShippingRule(
            $this->ruleSpecification()
        );

        $contextStub = $this->createShippingContext(
            Money::PLN(46000),
            Country::fromString('PLN')
        );
        $shippingCost = $rule->calculate($contextStub);

        $this->assertTrue(Money::PLN(0)->equals($shippingCost));
    }

    /**
     * @return CompositeSpecificationInterface<ContextPayloadInterface>
     */
    private function ruleSpecification(): CompositeSpecificationInterface
    {
        $USA = Country::fromString('USA');

        return MoneyOver::create(Money::PLN(40000))
                ->and(IsCountry::create($USA)->not())
        ;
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
