<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Specification\Shipping;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\MoneyOver;
use Money\Money;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(MoneyOver::class)]
final class MoneyOverTest extends TestCase
{
    #[Test]
    public function itReturnsTrueWhenMoneyValueIsOver(): void
    {
        $payload = $this->createStub(ContextPayloadInterface::class);
        $payload
          ->method('orderValue')
          ->willReturn(Money::PLN('100'))
        ;
        $context = $this->createStub(ContextInterface::class);
        $context
          ->method('payload')
          ->willReturn($payload)
        ;

        $spec = MoneyOver::create(Money::PLN('50'));

        $this->assertTrue($spec->isSatisfiedBy($context));
    }

    #[Test]
    public function itReturnFalseWhenMoneyValueIsLessThanThreshold(): void
    {
        $payload = $this->createStub(ContextPayloadInterface::class);
        $payload
          ->method('orderValue')
          ->willReturn(Money::PLN('100'))
        ;
        $context = $this->createStub(ContextInterface::class);
        $context
          ->method('payload')
          ->willReturn($payload)
        ;

        $spec = MoneyOver::create(Money::PLN('150'));

        $this->assertFalse($spec->isSatisfiedBy($context));
    }

    #[Test]
    public function itReturnFalseWhenMoneyValueIsEqual(): void
    {
        $payload = $this->createStub(ContextPayloadInterface::class);
        $payload
          ->method('orderValue')
          ->willReturn(Money::PLN('100'))
        ;
        $context = $this->createStub(ContextInterface::class);
        $context
          ->method('payload')
          ->willReturn($payload)
        ;

        $spec = MoneyOver::create(Money::PLN('100'));

        $this->assertFalse($spec->isSatisfiedBy($context));
    }
}
