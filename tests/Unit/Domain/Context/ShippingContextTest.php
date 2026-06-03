<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Context;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ShippingContext;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Money\Money;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ShippingContext::class)]
#[UsesClass(RuleId::class)]
final class ShippingContextTest extends TestCase
{
    #[Test]
    public function itShouldCreateConextWhenAppliedRule(): void
    {
        $payloadStub = $this->createStub(ContextPayloadInterface::class);

        $context = ShippingContext::create($payloadStub, [], Money::PLN('1000'));

        $this->assertEmpty($context->appliedRules());

        $ruleOne = RuleId::fromString('rule.test.one');
        $ruleTwo = RuleId::fromString('rule.test.two');
        $contextWithRules = $context
          ->withAppliedRule($ruleOne, Money::PLN('1500'))
          ->withAppliedRule($ruleTwo, Money::PLN('2000'))
        ;

        $appliedRules = $contextWithRules->appliedRules();

        $this->assertCount(2, $appliedRules);
        $this->assertContains($ruleOne, $appliedRules);
        $this->assertContains($ruleTwo, $appliedRules);
    }

    #[Test]
    public function itShouldPreserveInitialPaylaod(): void
    {
        $payloadStub = $this->createStub(ContextPayloadInterface::class);

        $context = ShippingContext::create($payloadStub, [], Money::PLN('1000'));
        $contextWithRule = $context->withAppliedRule(RuleId::fromString('rule.test.one'), Money::PLN('2000'));

        $this->assertSame($payloadStub, $context->payload());
        $this->assertSame($payloadStub, $contextWithRule->payload());
    }

    #[Test]
    public function itShouldReturnShippingCost(): void
    {
        $payloadStub = $this->createStub(ContextPayloadInterface::class);
        $initShippingCost = Money::PLN('1000');
        $updatedShippingCost = Money::PLN('20000');

        $context = ShippingContext::create($payloadStub, [], $initShippingCost);
        $contextWithRule = $context->withAppliedRule(RuleId::fromString('rule.test.one'), $updatedShippingCost);

        $this->assertSame($initShippingCost, $context->shippingCost());
        $this->assertSame($updatedShippingCost, $contextWithRule->shippingCost());
    }
}

