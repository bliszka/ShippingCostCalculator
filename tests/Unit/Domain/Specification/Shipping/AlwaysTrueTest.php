<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Specification\Shipping;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\AlwaysTrue;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(AlwaysTrue::class)]
final class AlwaysTrueTest extends TestCase
{
    #[Test]
    public function itReturnsTrue(): void
    {
        $context = $this->createStub(ContextInterface::class);

        $this->assertTrue(AlwaysTrue::create()->isSatisfiedBy($context));
    }
}
