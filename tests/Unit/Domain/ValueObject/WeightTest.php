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
}
