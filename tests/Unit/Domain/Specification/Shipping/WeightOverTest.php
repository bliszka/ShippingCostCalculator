<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Specification\Shipping;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\WeightOver;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Weight;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\WeightUnit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

// TODO: refactor using dataProvider

#[CoversClass(WeightOver::class)]
#[UsesClass(Weight::class)]
#[UsesClass(WeightUnit::class)]
final class WeightOverTest extends TestCase
{
    #[Test]
    public function itReturnsTrueWhenWeightIsOver(): void
    {
        $payload = $this->createStub(ContextPayloadInterface::class);
        $payload
          ->method('orderWeight')
          ->willReturn(Weight::fromString('6000', WeightUnit::Gram))
        ;

        $context = $this->createStub(ContextInterface::class);
        $context
          ->method('payload')
          ->willReturn($payload)
        ;

        $spec = WeightOver::create(Weight::fromString('5', WeightUnit::Kilogram));

        $this->assertTrue($spec->isSatisfiedBy($context));
    }

    #[Test]
    public function itReturnFalseWhenWeightIsLessThanThreshold(): void
    {
        $payload = $this->createStub(ContextPayloadInterface::class);
        $payload
          ->method('orderWeight')
          ->willReturn(Weight::fromString('4000', WeightUnit::Gram))
        ;

        $context = $this->createStub(ContextInterface::class);
        $context
          ->method('payload')
          ->willReturn($payload)
        ;

        $spec = WeightOver::create(Weight::fromString('4.5', WeightUnit::Kilogram));

        $this->assertFalse($spec->isSatisfiedBy($context));
    }

    #[Test]
    public function itReturnFalseWhenWeightIsEqual(): void
    {
        $payload = $this->createStub(ContextPayloadInterface::class);
        $payload
          ->method('orderWeight')
          ->willReturn(Weight::fromString('4000', WeightUnit::Gram))
        ;

        $context = $this->createStub(ContextInterface::class);
        $context
          ->method('payload')
          ->willReturn($payload)
        ;

        $spec = WeightOver::create(Weight::fromString('4', WeightUnit::Kilogram));

        $this->assertFalse($spec->isSatisfiedBy($context));
    }
}

