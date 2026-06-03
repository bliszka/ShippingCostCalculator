<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Domain\Rule;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\Contract\ShippingCostRuleInterface;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\AlwaysTrue;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Country;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Money\Money;

/**
 * @template TPayload of ContextPayloadInterface
 *
 * @implements ShippingCostRuleInterface<TPayload>
 */
class DefaultCostShippingRule implements ShippingCostRuleInterface
{
    protected Money $defaultShippingCost {
        set(Money $cost) {
            if ($cost->isNegative()) {
                throw new \InvalidArgumentException('Default shippping cost cannnt be negative');
            }
            $this->defaultShippingCost = $cost;
        }
    }

      /**
       *  TODO: Consider DS\Collection.
       *
       * @param array<string, Money> $shippintCostMap
       */
      public function __construct(
          protected array $shippintCostMap,
          Money $defaultShippingCost,
      ) {
          $this->defaultShippingCost = $defaultShippingCost;
      }

    public function ruleId(): RuleId
    {
        return RuleId::fromString('shipping.cost.default');
    }

    public static function priority(): int
    {
        return 256;
    }

    public function isApplicable(ContextInterface $context): bool
    {
        return AlwaysTrue::create()->isSatisfiedBy($context);
    }

    public function calculate(ContextInterface $context): Money
    {
        return $this->resolveShippingCost(
            $context->payload()->shippingCountry()
        );
    }

    private function resolveShippingCost(Country $country): Money
    {
        if (isset($this->shippintCostMap[(string) $country])) {
            return $this->shippintCostMap[(string) $country];
        }

        return $this->defaultShippingCost;
    }
}
