# Shipping Cost Calculator

## Requirements

- Docker

## Setup

```bash
docker compose build
make install
make start
```

## Commands

| Command                     | Description                             |
| --------------------------- | --------------------------------------- |
| `make start`                | Start Docker containers                 |
| `make stop`                 | Stop Docker containers                  |
| `make install`              | Install dependencies                    |
| `make test`                 | Run tests with HTML coverage report     |
| `make test-infection`       | Run mutation tests                      |
| `make test-coverage-report` | Serve HTML coverage report on localhost |
| `make phpstan`              | Run static analysis                     |
| `make cs-fix`               | Fix code style                          |
| `make cs-check`             | Check code style without fixing         |
| `make phpcs`                | Run PHP CodeSniffer                     |

## Design Patterns

**Specification** — shipping rule conditions are expressed as composable specifications (`MoneyOver`, `IsCountry`, `WeightOver`, `AlwaysTrue`). Specifications can be combined using `and()`, `or()`, `not()` defined in `AbstractCompositeSpecification`.

**Strategy** — each shipping rule implements `ShippingCostRuleInterface`, allowing rules to be swapped or extended without modifying the calculator.

**Template Method** — `AbstractHalfPriceShippingRule` defines the `calculate()` algorithm, leaving `isApplicable()` to concrete subclasses.

**Value Object** — `Country`, `RuleId`, `Weight`, `WeightUnit` are immutable value objects with no identity beyond their value.

**Static Factory Method** — specifications and rules expose a `create()` static constructor to improve readability at the call site.

## TODO

### Symfony Bundle Integration

> Documentation:
> [Symfony Bundle](https://symfony.com/doc/current/bundles.html)
> [Service Container — instanceof](https://symfony.com/doc/current/service_container/tags.html#autoconfiguring-tags-with-instanceof)

To integrate with Symfony, wrap this library in a bundle. Key points:

- All classes implementing `ShippingCostRuleInterface` are automatically tagged using `_instanceof` in `services.yaml` — no manual tagging per rule required.
- By default, `ShippingCostCalculator` processes rules in the order they are provided — it does not sort them internally.
- Each rule exposes a `priority()` method which is intended for use during Symfony integration. Before passing rules to the calculator, sort them by priority in descending order.
- The recommended approach is to use a Symfony tagged iterator injected into a factory service that sorts rules by `priority()` before passing them to the calculator.

```yaml
# services.yaml
services:
  _instanceof:
    Bliszka\ShippingCostCalculator\Domain\Rule\Contract\ShippingCostRuleInterface:
      tags:
        - { name: shipping.rule }

  App\Shipping\RuleFactory:
    arguments:
      - !tagged_iterator shipping.rule
```

```php
// Factory collecting and sorting rules
$rules = iterator_to_array($taggedRules);
usort($rules, fn($a, $b) => $b->priority() <=> $a->priority());
$calculator->calculate($context, $rules);
```
