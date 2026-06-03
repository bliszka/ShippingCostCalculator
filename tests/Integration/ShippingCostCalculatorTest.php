<?php

declare(strict_types=1);

namespace Bliszka\ShippingCostCalculator\Tests\Integration;

use Bliszka\ShippingCostCalculator\Domain\Context\ContextInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ContextPayloadInterface;
use Bliszka\ShippingCostCalculator\Domain\Context\ShippingContext;
use Bliszka\ShippingCostCalculator\Domain\Rule\Contract\ShippingCostRuleInterface;
use Bliszka\ShippingCostCalculator\Domain\Rule\DefaultCostShippingRule;
use Bliszka\ShippingCostCalculator\Domain\Rule\FreeShippingRule;
use Bliszka\ShippingCostCalculator\Domain\Rule\FridayOffShippingRule;
use Bliszka\ShippingCostCalculator\Domain\Rule\HalfPriceUSAShippingRule;
use Bliszka\ShippingCostCalculator\Domain\Rule\WeightOverShippingRule;
use Bliszka\ShippingCostCalculator\Domain\ShippingCostCalculator;
use Bliszka\ShippingCostCalculator\Domain\Specification\AndSpecification;
use Bliszka\ShippingCostCalculator\Domain\Specification\NotSpecification;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\AlwaysTrue;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\IsCountry;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\IsDayOfWeek;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\MoneyOver;
use Bliszka\ShippingCostCalculator\Domain\Specification\Shipping\WeightOver;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Country;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\RuleId;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\Weight;
use Bliszka\ShippingCostCalculator\Domain\ValueObject\WeightUnit;
use Bliszka\ShippingCostCalculator\Tests\Fixtures\Context\StubPayload;
use Money\Money;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(ShippingCostCalculator::class)]
#[CoversClass(ShippingContext::class)]
#[CoversClass(AndSpecification::class)]
#[CoversClass(NotSpecification::class)]
#[CoversClass(IsCountry::class)]
#[CoversClass(AlwaysTrue::class)]
#[CoversClass(MoneyOver::class)]
#[CoversClass(WeightOver::class)]
#[CoversClass(IsDayOfWeek::class)]
#[CoversClass(Country::class)]
#[CoversClass(RuleId::class)]
#[CoversClass(Weight::class)]
#[CoversClass(WeightUnit::class)]
#[CoversClass(DefaultCostShippingRule::class)]
#[CoversClass(FreeShippingRule::class)]
#[CoversClass(WeightOverShippingRule::class)]
#[CoversClass(FridayOffShippingRule::class)]
#[CoversClass(HalfPriceUSAShippingRule::class)]
final class ShippingCostCalculatorTest extends TestCase
{
    /**
     * @param ContextInterface<ContextPayloadInterface>                $context
     * @param list<ShippingCostRuleInterface<ContextPayloadInterface>> $rules
     */
    #[Test]
    #[DataProvider('rulesDataProvider')]
    public function itShouldCalculateShippingCost(ContextInterface $context, array $rules, Money $expectedCost): void
    {
        $calculator = new ShippingCostCalculator();

        $shippingCost = $calculator->calculate($context, $rules);

        $this->assertTrue($expectedCost->equals($shippingCost));
    }

    /**
     * @return \Generator<
     *            string,
     *            array{
     *                context:ContextInterface<ContextPayloadInterface>,
     *                rules:array<int,mixed>,
     *                expectedCost:Money
     *            }
     *          >
     */
    public static function rulesDataProvider(): \Generator
    {
        yield 'free shipping: PLN order value 500PLN' => [
            'context' => ShippingContext::create(
                new StubPayload(
                    new \DateTimeImmutable('2026-06-03'),
                    Weight::fromString('20', WeightUnit::Kilogram),
                    Country::fromString('PLN'),
                    Money::PLN('50000')
                ),
                [],
                Money::PLN(0)
            ),
            'rules' => [
                self::defaultCostRule(),
                self::wieghtOverRule(),
                self::freeShippingRule(),
                self::halfPriceUSARule(),
                self::fridayOffRule(),
            ],
            'expectedCost' => Money::PLN(0),
        ];

        yield 'heavy package: Country PL, 7.2kg and order value 45.99PLN' => [
            'context' => ShippingContext::create(
                new StubPayload(
                    new \DateTimeImmutable('2026-06-03'),
                    Weight::fromString('7.2', WeightUnit::Kilogram),
                    Country::fromString('PL'),
                    Money::PLN('4599')
                ),
                [],
                Money::PLN(0)
            ),
            'rules' => [
                self::defaultCostRule(),
                self::wieghtOverRule(),
                self::freeShippingRule(),
                self::halfPriceUSARule(),
                self::fridayOffRule(),
            ],
            'expectedCost' => Money::PLN('1900'),
        ];
        yield 'shipping to USA: weight 7.2kg and order value 401' => [
            'context' => ShippingContext::create(
                new StubPayload(
                    new \DateTimeImmutable('2026-06-03'),
                    Weight::fromString('7.2', WeightUnit::Kilogram),
                    Country::fromString('USA'),
                    Money::PLN('40100')
                ),
                [],
                Money::PLN(0)
            ),
            'rules' => [
                self::defaultCostRule(),
                self::wieghtOverRule(),
                self::freeShippingRule(),
                self::halfPriceUSARule(),
                self::fridayOffRule(),
            ],
            'expectedCost' => Money::PLN('2950'),
        ];
        // yield 'shipping to USA when order over 400 and ordered in Friday' => [];
    }

    /**
     * @return DefaultCostShippingRule<ContextPayloadInterface>
     */
    private static function defaultCostRule(): DefaultCostShippingRule
    {
        $defaultShippintCost = Money::PLN('3999');
        $shippingCostMap = [
            'PL' => Money::PLN('1000'),
            'DE' => Money::PLN('2000'),
            'USA' => Money::PLN('5000'),
        ];

        return new DefaultCostShippingRule(
            $shippingCostMap,
            $defaultShippintCost,
        );
    }

    private static function wieghtOverRule(): WeightOverShippingRule
    {
        return new WeightOverShippingRule(
            Weight::fromString('5', WeightUnit::Kilogram),
            Weight::fromString('1', WeightUnit::Kilogram),
            Money::PLN(300)
        );
    }

    private static function freeShippingRule(): FreeShippingRule
    {
        return new FreeShippingRule(
            MoneyOver::create(Money::PLN(40000))
            ->and(
                IsCountry::create(Country::fromString('USA'))->not()
            )
        );
    }

    private static function halfPriceUSARule(): HalfPriceUSAShippingRule
    {
        return new HalfPriceUSAShippingRule(Money::PLN('40000'));
    }

    private static function fridayOffRule(): FridayOffShippingRule
    {
        return new FridayOffShippingRule();
    }
}
