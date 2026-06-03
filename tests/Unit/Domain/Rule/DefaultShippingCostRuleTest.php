<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\DefaultCostShippingRule;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\AlwaysTrue;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Country;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Money\Money;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DefaultCostShippingRule::class)]
#[UsesClass(AlwaysTrue::class)]
#[UsesClass(Country::class)]
#[UsesClass(RuleId::class)]
final class DefaultShippingCostRuleTest extends TestCase
{
    use ShippingRuleAssertionTrait;

    #[Test]
    public function itReturnRuleName(): void
    {
        $shippingRule = new DefaultCostShippingRule([], Money::PLN('3099'));

        $this->assertShippingRuleId(
            $shippingRule,
            RuleId::fromString('shipping.cost.default')
        );
    }

    #[Test]
    public function itRetrunTrue(): void
    {
        $rule = new DefaultCostShippingRule([], Money::PLN('3099'));

        $context = $this->createStub(ContextInterface::class);

        $this->assertTrue($rule->isApplicable($context));
    }

    #[Test]
    public function itReturnDefaultShippingCostForNotDefinedCountry(): void
    {
        $defaultValue = Money::PLN('3099');
        $rule = new DefaultCostShippingRule([], $defaultValue);

        $payload = $this->createStub(ContextPayloadInterface::class);
        $payload
            ->method('shippingCountry')
            ->willReturn(Country::fromString('IT'))
        ;

        $context = $this->createStub(ContextInterface::class);
        $context
            ->method('payload')
            ->willReturn($payload)
        ;

        $this->assertTrue(
            $rule->calculate($context)->equals($defaultValue)
        );
    }

    #[Test]
    public function itReturnShippingCostForKnowCountry(): void
    {
        $defaultValue = Money::PLN('3099');
        $shippingCostMap = [
            'PL' => Money::PLN('1000'),
            'DE' => Money::PLN('2000'),
            'USA' => Money::PLN('5000'),
        ];

        $rule = new DefaultCostShippingRule($shippingCostMap, $defaultValue);

        $context = $this->createShippingContext(Country::fromString('DE'));

        $this->assertTrue(
            Money::PLN('2000')
              ->equals($rule->calculate($context))
        );
    }

    /**
     * @return ContextInterface<ContextPayloadInterface>
     */
    private function createShippingContext(Country $country): ContextInterface
    {
        $payload = $this->createStub(ContextPayloadInterface::class);
        $payload
            ->method('shippingCountry')
            ->willReturn($country)
        ;

        $context = $this->createStub(ContextInterface::class);
        $context
            ->method('payload')
            ->willReturn($payload)
        ;

        return $context;
    }
}
