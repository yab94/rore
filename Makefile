.PHONY: help build up down install test test-coverage shell clean logs

# Variables
DOCKER_COMPOSE := $(shell command -v docker-compose 2> /dev/null || echo "docker compose")
SUDO := $(shell if groups | grep -q docker; then echo ""; else echo "sudo"; fi)
DOCKER_CMD = $(SUDO) $(DOCKER_COMPOSE)
PHP_CONTAINER = rore-php

# Colors for output
GREEN  := $(shell tput -Txterm setaf 2)
YELLOW := $(shell tput -Txterm setaf 3)
RESET  := $(shell tput -Txterm sgr0)

help: ## Affiche cette aide
	@echo ""
	@echo "${GREEN}Rore Framework - Commandes disponibles${RESET}"
	@echo ""
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  ${YELLOW}%-20s${RESET} %s\n", $$1, $$2}'
	@echo ""

build: ## Construit les images Docker
	$(DOCKER_CMD) build

up: ## Démarre les conteneurs en arrière-plan
	$(DOCKER_CMD) up -d php

down: ## Arrête et supprime les conteneurs
	$(DOCKER_CMD) down

install: ## Installe les dépendances Composer
	$(DOCKER_CMD) run --rm php composer install

update: ## Met à jour les dépendances Composer
	$(DOCKER_CMD) run --rm php composer update

test: ## Lance les tests PHPUnit
	$(DOCKER_CMD) run --rm test

test-filter: ## Lance un test spécifique (usage: make test-filter FILTER=testName)
	$(DOCKER_CMD) run --rm test vendor/bin/phpunit --filter $(FILTER)

test-coverage: ## Lance les tests avec la couverture de code
	$(DOCKER_CMD) run --rm test vendor/bin/phpunit --coverage-html coverage

test-file: ## Lance les tests d'un fichier spécifique (usage: make test-file FILE=tests/Http/RouteTest.php)
	$(DOCKER_CMD) run --rm test vendor/bin/phpunit $(FILE)

shell: ## Ouvre un shell dans le conteneur PHP
	$(DOCKER_CMD) exec php sh

bash: shell ## Alias pour shell

logs: ## Affiche les logs des conteneurs
	$(DOCKER_CMD) logs -f

clean: ## Nettoie les fichiers temporaires
	rm -rf vendor/ coverage/ .phpunit.cache/
	$(DOCKER_CMD) down -v

rebuild: clean build install ## Reconstruit tout depuis zéro

autoload: ## Régénère l'autoloader Composer
	$(DOCKER_CMD) run --rm php composer dump-autoload

# Alias courts
t: test ## Alias court pour test
i: install ## Alias court pour install
s: shell ## Alias court pour shell
