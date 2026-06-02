<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\ValueObject;

use Bliszka\ShippingCostCalculator\Domain\ValueObject\Weight;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\WeightUnit;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Weight::class)]
#[UsesClass(WeightUnit::class)]
final class WeightTest extends TestCase
{
    #[Test]
    public function itReturnsTrueWhenWeightsAreEqual(): void
    {
        $weightInKg = Weight::fromString('1', WeightUnit::Kilogram);
        $weightInGram = Weight::fromString('1000', WeightUnit::Gram);

        $this->assertTrue($weightInKg->equal($weightInGram));
    }

    #[Test]
    public function itReturnTrueWhenComparedWeightIsLower(): void
    {
        $weightInKg = Weight::fromString('1', WeightUnit::Kilogram);
        $weightInGram = Weight::fromString('900', WeightUnit::Gram);

        $this->assertTrue($weightInKg->greaterThan($weightInGram));
    }

    #[Test]
    public function itReturnFalseWhenComparedWeightIsGreater(): void
    {
        $weightInKg = Weight::fromString('1', WeightUnit::Kilogram);
        $weightInGram = Weight::fromString('1200', WeightUnit::Gram);

        $this->assertFalse($weightInKg->greaterThan($weightInGram));
    }

    #[Test]
    public function itReturnDifferenceWhenSubstract(): void
    {
        $weight = Weight::fromString('50.5', WeightUnit::Kilogram);
        $subtrahend = Weight::fromString('10.4', WeightUnit::Kilogram);

        $difference = $weight->subtract($subtrahend);

        $expectedResultInKg = Weight::fromString('40.1', WeightUnit::Kilogram);
        $expectedResultInGram = Weight::fromString('40100', WeightUnit::Gram);

        $this->assertTrue($expectedResultInKg->equal($difference));
        $this->assertTrue($expectedResultInGram->equal($difference));
    }

    #[Test]
    public function itReturnRemainderWhenDivide(): void
    {
        $weight = Weight::fromString('50.5', WeightUnit::Kilogram);
        $divisor = Weight::fromString('2', WeightUnit::Gram);

        $reminder = $weight->divide($divisor);

        $expectedReminderInKg = Weight::fromString('25.25', WeightUnit::Kilogram);
        $expectedReminderInGram = Weight::fromString('25250', WeightUnit::Gram);

        $this->assertTrue($expectedReminderInKg->equal($reminder));
        $this->assertTrue($expectedReminderInGram->equal($reminder));
    }

    #[Test]
    public function itThrowErrorWhenDivideByZeo(): void
    {
        $weight = Weight::fromString('50.5', WeightUnit::Kilogram);
        $divisor = Weight::fromString('0', WeightUnit::Gram);

        $this->expectException(\InvalidArgumentException::class);

        $weight->divide($divisor);
    }
}
