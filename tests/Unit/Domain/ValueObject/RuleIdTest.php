<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\ValueObject;

use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(RuleId::class)]
final class RuleIdTest extends TestCase
{
    #[Test]
    public function itReturnsTrueWhenValuesEqual(): void
    {
        $baseValue = RuleId::fromString('rule.one');
        $compareValue = RuleId::fromString('rule.one');

        $this->assertTrue($baseValue->equals($compareValue));
    }

    #[Test]
    public function itReturnsFalseWhenValuesNotEqual(): void
    {
        $baseValue = RuleId::fromString('rule.one');
        $compareValue = RuleId::fromString('rule.two');

        $this->assertFalse($baseValue->equals($compareValue));
    }
}
