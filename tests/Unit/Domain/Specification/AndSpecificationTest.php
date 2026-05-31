<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Specification;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\AndSpecification;
use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\CompositeSpecificationInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(AndSpecification::class)]
final class AndSpecificationTest extends TestCase
{
    #[Test]
    public function itReturnsTrueWhenAllSpecificationsSatisfied(): void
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
          ->willReturn(true)
        ;

        $andSpec = AndSpecification::create(
            $specFirstStub,
            $specSecondStub,
        );
        $this->assertTrue($andSpec->isSatisfiedBy($context));
    }

    #[Test]
    public function itReturnFalseWhenOneSpecificationFails(): void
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

        $andSpec = AndSpecification::create(
            $specFirstStub,
            $specSecondStub
        );

        $this->assertFalse($andSpec->isSatisfiedBy($context));
    }
}
