<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Context;

use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Money\Money;

/**
 * @template-covariant TPayload of ContextPayloadInterface
 */
interface ContextInterface
{
    /**
     * @param array<string> $appliedRules
     */
    public static function create(
        ContextPayloadInterface $payload,
        array $appliedRules,
        Money $shippingCost,
    ): static;

    public function withAppliedRule(
        RuleId $rule,
        Money $shippingCost,
    ): static;

    /**
     * @return TPayload
     */
    public function payload(): object;

    /** @return list<RuleId>  */
    public function appliedRules(): array;

    public function shippingCost(): Money;
}
