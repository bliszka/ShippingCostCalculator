<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\ValueObject;

use Bliszka\ShippingCostCalculator\Domain\ValueObject\Country;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Country::class)]
final class CountryTest extends TestCase
{
    #[Test]
    public function itReturnsTrueWhenValuesEqual(): void
    {
        $usa = Country::fromString('USA');
        $compareValue = Country::fromString('USA');

        $this->assertSame('USA', (string) $compareValue);
        $this->assertTrue($usa->equals($compareValue));
    }

    #[Test]
    public function itReturnsFalseWhenValuesNotEqual(): void
    {
        $usa = Country::fromString('USA');
        $de = Country::fromString('DE');

        $this->assertFalse($usa->equals($de));
    }
}
