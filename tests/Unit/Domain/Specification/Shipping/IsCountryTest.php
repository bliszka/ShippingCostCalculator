<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Specification\Shipping;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\IsCountry;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Country;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(IsCountry::class)]
#[UsesClass(Country::class)]
final class IsCountryTest extends TestCase
{
    #[Test]
    public function itReturnsTrueWhenCountryMatch(): void
    {
        $payload = $this->createStub(ContextPayloadInterface::class);
        $payload
          ->method('shippingCountry')
          ->willReturn(Country::fromString('PLN'))
        ;
        $context = $this->createStub(ContextInterface::class);
        $context
          ->method('payload')
          ->willReturn($payload)
        ;

        $spec = IsCountry::create(Country::fromString('PLN'));

        $this->assertTrue($spec->isSatisfiedBy($context));
    }

    #[Test]
    public function itReturnsFalseWhenCountryMismatch(): void
    {
        $payload = $this->createStub(ContextPayloadInterface::class);
        $payload
          ->method('shippingCountry')
          ->willReturn(Country::fromString('PLN'))
        ;
        $context = $this->createStub(ContextInterface::class);
        $context
          ->method('payload')
          ->willReturn($payload)
        ;

        $spec = IsCountry::create(Country::fromString('USD'));

        $this->assertFalse($spec->isSatisfiedBy($context));
    }
}
