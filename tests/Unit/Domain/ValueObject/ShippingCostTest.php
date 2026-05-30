<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\ValueObject;

use Bliszka\ShippingCostCalculator\Domain\ValueObject\ShippingCost;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(ShippingCost::class)]
final class ShippingCostTest extends TestCase
{
    #[Test]
    public function itReturnsTrueWhenValuesAreNumericallyEqual(): void
    {
        $baseValue = ShippingCost::fromString('15.990');
        $compareValue = ShippingCost::fromString('15.99');

        $this->assertTrue($baseValue->equals($compareValue));
    }

    #[Test]
    public function itReturnsFalseWhenValuesNotEqual(): void
    {
        $baseValue = ShippingCost::fromString('15.99');
        $compareValue = ShippingCost::fromString('15.98');

        $this->assertFalse($baseValue->equals($compareValue));
    }

    #[Test]
    public function itReturnsTrueWhenGreaterThan(): void
    {
        $baseValue = ShippingCost::fromString('15.999');
        $compareValue = ShippingCost::fromString('15.98');

        $this->assertTrue($baseValue->isGreaterThan($compareValue));
    }

    #[Test]
    public function itReturnsFalseWhenNotGreaterThan(): void
    {
        $baseValue = ShippingCost::fromString('15.999');
        $compareValue = ShippingCost::fromString('16.98');

        $this->assertFalse($baseValue->isGreaterThan($compareValue));
    }
}
