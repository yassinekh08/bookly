.DEFAULT_GOAL := help

COMPOSE := docker compose
PHP := $(COMPOSE) exec php php
COMPOSER := $(COMPOSE) exec php composer

.PHONY: help setup up down restart build logs shell install migrate test phpstan cs-check cs-fix deptrac audit qa

help: ## Show available targets
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-14s\033[0m %s\n", $$1, $$2}'

setup: ## First-time local setup: env file, build, install deps, migrate
	test -f .env.local || cp .env.local.example .env.local
	$(COMPOSE) up -d --build
	$(COMPOSER) install --no-interaction
	$(PHP) bin/console doctrine:migrations:migrate --no-interaction

up: ## Start Docker services
	$(COMPOSE) up -d

down: ## Stop Docker services
	$(COMPOSE) down

restart: down up ## Restart Docker services

build: ## Rebuild Docker images
	$(COMPOSE) build

logs: ## Tail Docker logs
	$(COMPOSE) logs -f

shell: ## Open a shell inside the PHP container
	$(COMPOSE) exec php sh

install: ## Install Composer dependencies inside Docker
	$(COMPOSER) install

migrate: ## Run database migrations
	$(PHP) bin/console doctrine:migrations:migrate --no-interaction

test: ## Run PHPUnit test suite
	$(COMPOSE) exec -e APP_ENV=test php vendor/bin/phpunit

phpstan: ## Run PHPStan static analysis
	$(PHP) vendor/bin/phpstan analyse --memory-limit=512M

cs-check: ## Check coding style (dry run)
	$(PHP) vendor/bin/php-cs-fixer fix --dry-run --diff

cs-fix: ## Fix coding style
	$(PHP) vendor/bin/php-cs-fixer fix

deptrac: ## Check module architecture boundaries
	$(PHP) vendor/bin/deptrac analyse --config-file=deptrac.yaml

audit: ## Run Composer security audit
	$(COMPOSER) audit

qa: cs-check phpstan deptrac test audit ## Run all quality gates
