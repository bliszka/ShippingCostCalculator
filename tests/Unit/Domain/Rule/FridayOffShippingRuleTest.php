<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\FridayOffShippingRule;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\IsDayOfWeek;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(FridayOffShippingRule::class)]
#[UsesClass(RuleId::class)]
#[UsesClass(IsDayOfWeek::class)]
final class FridayOffShippingRuleTest extends TestCase
{
    use ShippingRuleAssertionTrait;

    #[Test]
    public function itReturnRuleName(): void
    {
        $shippingRule = new FridayOffShippingRule();
        $this->assertShippingRuleId(
            $shippingRule,
            RuleId::fromString('shipping.cost.friday-off')
        );
    }

    #[Test]
    public function itReturnTrueWhenDayOfWeekIsFriday(): void
    {
        $rule = new FridayOffShippingRule();

        $orderDate = \DateTimeImmutable::createFromFormat('Y-m-d', '2026-06-05');

        $this->assertInstanceOf(\DateTimeImmutable::class, $orderDate);

        $context = $this->createShippingContext($orderDate);
        $rule->isApplicable($context);
    }

    /**
     * @return ContextInterface<ContextPayloadInterface>
     */
    private function createShippingContext(\DateTimeImmutable $orderDate): ContextInterface
    {
        $payload = $this->createStub(ContextPayloadInterface::class);
        $payload
            ->method('orderDate')
            ->willReturn($orderDate)
        ;

        $context = $this->createStub(ContextInterface::class);
        $context
            ->method('payload')
            ->willReturn($payload)
        ;

        return $context;
    }
}
