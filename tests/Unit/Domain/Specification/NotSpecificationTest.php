<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Unit\Domain\Specification;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Contract\CompositeSpecificationInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\NotSpecification;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(NotSpecification::class)]
final class NotSpecificationTest extends TestCase
{
    #[Test]
    public function itShouldNegatePassedSpecification(): void
    {
        $context = $this->createStub(ContextInterface::class);

        $specTrueStub = $this->createStub(CompositeSpecificationInterface::class);
        $specTrueStub
          ->method('isSatisfiedBy')
          ->willReturn(true)
        ;

        $specFalseStub = $this->createStub(CompositeSpecificationInterface::class);
        $specFalseStub
          ->method('isSatisfiedBy')
          ->willReturn(false);

        $notForTrueSpec = NotSpecification::create($specTrueStub);
        $notForFalseSpec = NotSpecification::create($specFalseStub);

        $this->assertFalse($notForTrueSpec->isSatisfiedBy($context));
        $this->assertTrue($notForFalseSpec->isSatisfiedBy($context));
    }
}
