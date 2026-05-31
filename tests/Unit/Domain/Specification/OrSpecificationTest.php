<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Specification;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\CompositeSpecificationInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\OrSpecification;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(OrSpecification::class)]
final class OrSpecificationTest extends TestCase
{
    #[Test]
    public function itShouldReturnTrueWhenAtLeasOneSpecificationsSatisfied(): void
    {
        $context = $this->createStub(ContextInterface::class);

        $specFirstStub = $this->createStub(CompositeSpecificationInterface::class);
        $specFirstStub
          ->method('isSatisfiedBy')
          ->willReturn(true)
        ;
        $specSecondStub = $this->createStub(CompositeSpecificationInterface::class);
        $specSecondStub
          ->method('isSatisfiedBy')
          ->willReturn(false)
        ;

        $orSpec = OrSpecification::create($specFirstStub, $specSecondStub);

        $this->assertTrue($orSpec->isSatisfiedBy($context));
    }

    #[Test]
    public function itShouldReturnFalseWhenAllSpecificationFails(): void
    {
        $context = $this->createStub(ContextInterface::class);

        $specFirstStub = $this->createStub(CompositeSpecificationInterface::class);
        $specFirstStub
          ->method('isSatisfiedBy')
          ->willReturn(false)
        ;
        $specSecondStub = $this->createStub(CompositeSpecificationInterface::class);
        $specSecondStub
          ->method('isSatisfiedBy')
          ->willReturn(false)
        ;

        $orSpec = OrSpecification::create($specFirstStub, $specSecondStub);
        $this->assertFalse($orSpec->isSatisfiedBy($context));
    }
}
