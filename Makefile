.PHONY: install start stop test test-infection coverage-report phpstan cs-fix cs-check phpcs

RUN = docker compose
RUN_EXEC = $(RUN) exec app
install:
	$(RUN_EXEC) composer install
	$(RUN_EXEC) vendor/bin/phpcs --config-set installed_paths vendor/escapestudios/symfony2-coding-standard

start:
	$(RUN) up -d

stop:
	$(RUN) stop

test:
	$(RUN_EXEC) vendor/bin/phpunit --coverage-html code-coverage

test-infection:
	$(RUN_EXEC) vendor/bin/infection --threads=4

test-coverage-report:
	npx http-serve code-coverage

phpstan:
	$(RUN_EXEC) vendor/bin/phpstan --memory-limit=256M analyse

cs-fix:
	$(RUN_EXEC) vendor/bin/php-cs-fixer fix

cs-check:
	$(RUN_EXEC) vendor/bin/php-cs-fixer fix --dry-run --diff

phpcs:
	$(RUN_EXEC) vendor/bin/phpcs


