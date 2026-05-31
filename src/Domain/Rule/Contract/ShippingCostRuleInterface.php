<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Rule\Contract;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Money\Money;

/**
 * @template TPayload of ContextPayloadInterface
 */
interface ShippingCostRuleInterface
{
    public function ruleId(): RuleId;

    /** @return positive-int */
    public static function priority(): int;

    /**
     * @param ContextInterface<TPayload> $context
     */
    public function isApplicable(ContextInterface $context): bool;

    /**
     * @param ContextInterface<TPayload> $context
     */
    public function calculate(ContextInterface $context): Money;
}
