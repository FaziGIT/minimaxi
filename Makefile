# PHP, Composer et Node sont dans le service php (image FrankenPHP)
PHP_EXEC=docker compose exec php

# Commande par défaut
.PHONY: help
help:
	@echo "Commandes disponibles :"
	@echo "  make symfony [cmd] [args...]   - Exécuter une commande Symfony (php bin/console)"
	@echo "  make npm [cmd] [args...]       - Exécuter une commande npm (rajouter -- si vous ajoutez des arguments)"
	@echo "  make up                       - Démarrer les conteneurs avec 'docker compose up -d'"
	@echo "  make up-build                 - Démarrer les conteneurs avec 'docker compose up --build -d'"
	@echo "  make down                     - Arrêter et supprimer les conteneurs avec 'docker compose down'"
	@echo "  make test                     - Recréer la base de test (migrations + fixtures) puis lancer PHPUnit"
	@echo "Exemples :"
	@echo "  make symfony make:controller xxx"
	@echo "  make npm run watch"
	@echo "  make npm -- -v"
	@echo "  make npx tailwindcss init -p"
	@echo "  make up"
	@echo "  make up-build"
	@echo "  make down"

# Exécuter une commande Symfony (php bin/console)
.PHONY: symfony
symfony:
	@$(PHP_EXEC) php bin/console $(filter-out $@,$(MAKECMDGOALS))

# Exécuter une commande npm
.PHONY: npm
npm:
	@$(PHP_EXEC) npm $(filter-out $@,$(MAKECMDGOALS))

# Exécuter une commande npm (tailwind)
.PHONY: npx
npx:
	@$(PHP_EXEC) npx $(filter-out $@,$(MAKECMDGOALS))

.PHONY: composer
composer:
	@$(PHP_EXEC) composer $(filter-out $@,$(MAKECMDGOALS))

# Démarrer les conteneurs avec 'docker compose up --build -d'
.PHONY: up-build
up-build:
	@docker compose up --build -d

# Démarrer les conteneurs en mode détaché ('docker compose up -d')
.PHONY: up
up:
	@docker compose up -d

# Arrêter et supprimer les conteneurs avec 'docker compose down'
.PHONY: down
down:
	@docker compose down

.PHONY: fixtures
fixtures:
	@$(PHP_EXEC) php bin/console h:f:l --no-interaction

.PHONY: migrate
migrate:
	@$(PHP_EXEC) php bin/console d:m:m --no-interaction

.PHONY: composer-install
composer-install:
	@$(PHP_EXEC) composer install

.PHONY: test-db
test-db:
	@$(PHP_EXEC) php bin/console doctrine:database:drop --env=test --force --if-exists --no-interaction
	@$(PHP_EXEC) php bin/console doctrine:database:create --env=test --no-interaction
	@$(PHP_EXEC) php bin/console doctrine:migrations:migrate --env=test --no-interaction
	@$(PHP_EXEC) php bin/console hautelook:fixtures:load --env=test --no-interaction

# Recrée la base de test (migrations + fixtures) avant chaque exécution :
# les tests fonctionnels écrivent en base (ex. l'inscription)
.PHONY: test
test: test-db
	@docker compose exec -e APP_ENV=test php php bin/phpunit

# Éviter les erreurs pour les cibles dynamiques
%:
	@:
