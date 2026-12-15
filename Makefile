.DEFAULT_GOAL := help

.PHONY: help server-start server-stop server-status check phpstan-check cs-check cs-fix

help: ## List available commands
	@awk 'BEGIN {FS = ":.*## "} /^[a-z-]+:.*## / {printf "  make %-16s %s\n", $$1, $$2}' $(MAKEFILE_LIST)

server-start: ## Start the Symfony development server in the background
	symfony server:start -d

server-stop: ## Stop the Symfony development server
	symfony server:stop

server-status: ## Show the Symfony development server status
	symfony server:status

check: phpstan-check cs-check ## Run all checks without changing source files

phpstan-check: ## Run PHPStan
	vendor/bin/phpstan analyse

cs-check: ## Show PHP CS Fixer changes without applying them
	vendor/bin/php-cs-fixer fix --dry-run --diff

cs-fix: ## Apply PHP CS Fixer changes
	vendor/bin/php-cs-fixer fix
