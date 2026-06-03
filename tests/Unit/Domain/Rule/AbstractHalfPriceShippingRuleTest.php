<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\AbstractHalfPriceShippingRule;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\AlwaysTrue;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Bliszka\ShippingCostCalculator\Tests\Fixtures\Rule\StubHalfPriceShippingRule;
use Money\Money;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AbstractHalfPriceShippingRule::class)]
#[UsesClass(RuleId::class)]
#[UsesClass(AlwaysTrue::class)]
final class AbstractHalfPriceShippingRuleTest extends TestCase
{
    #[Test]
    public function itReturnHalfPriceOfShippingCost(): void
    {
        $halfPriceRule = new StubHalfPriceShippingRule(AlwaysTrue::create());

        $context = $this->createStub(ContextInterface::class);
        $context
          ->method('shippingCost')
          ->willReturn(Money::PLN('1000'))
        ;

        $shippingCost = $halfPriceRule->calculate($context);

        $this->assertTrue(Money::PLN('500')->equals($shippingCost));
    }
}
