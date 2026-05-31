<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Context;

use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Money\Money;

/**
 * @implements ContextInterface<ContextPayloadInterface>
 */
final class ShippingContext implements ContextInterface
{
    /**
     * @param list<RuleId> $appliedRules
     */
    private function __construct(
        private ContextPayloadInterface $payload,
        private array $appliedRules,
        private Money $shippingCost,
    ) {
    }

    public function payload(): object
    {
        return $this->payload;
    }

    public function appliedRules(): array
    {
        return $this->appliedRules;
    }

    public function shippingCost(): Money
    {
        return $this->shippingCost;
    }

    /**
     * @param list<RuleId> $appliedRules
     */
    public static function create(
        ContextPayloadInterface $payload,
        array $appliedRules,
        Money $shippingCost,
    ): self {
        return new self(
            $payload,
            $appliedRules,
            $shippingCost
        );
    }

    public function withAppliedRule(
        RuleId $rule,
        Money $shippingCost,
    ): self {
        return new self(
            $this->payload,
            [...$this->appliedRules, $rule],
            $shippingCost
        );
    }
}
