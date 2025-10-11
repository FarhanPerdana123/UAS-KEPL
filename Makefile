# Makefile for UTS KEPL Laravel Docker Project

# Variables
DOCKER_COMPOSE = docker-compose
APP_CONTAINER = uts-kepl-app
DB_CONTAINER = uts-kepl-db

# Help command
.PHONY: help
help:
	@echo "Available commands:"
	@echo "  make setup      - First time setup (copy .env, build, install deps)"
	@echo "  make build      - Build Docker images"
	@echo "  make up         - Start all services"
	@echo "  make down       - Stop all services"
	@echo "  make restart    - Restart all services"
	@echo "  make logs       - Show logs"
	@echo "  make shell      - Access app container shell"
	@echo "  make install    - Install dependencies"
	@echo "  make migrate    - Run database migrations"
	@echo "  make seed       - Run database seeders"
	@echo "  make fresh      - Fresh database with seed"
	@echo "  make test       - Run tests"
	@echo "  make artisan    - Run artisan command (usage: make artisan cmd='make:controller Test')"
	@echo "  make composer   - Run composer command (usage: make composer cmd='require package')"
	@echo "  make npm        - Run npm command (usage: make npm cmd='run dev')"

# Setup command for first time
.PHONY: setup
setup:
	@echo "Setting up UTS KEPL project..."
	$(DOCKER_COMPOSE) build
	$(DOCKER_COMPOSE) up -d
	@echo "Waiting for database to be ready..."
	@timeout /t 10
	$(DOCKER_COMPOSE) exec app composer install
	$(DOCKER_COMPOSE) exec app php artisan migrate --seed
	@echo "Setup complete! Access your app at http://127.0.0.1:8000"

# Docker commands
.PHONY: build up down restart logs shell
build:
	$(DOCKER_COMPOSE) build

up:
	$(DOCKER_COMPOSE) up -d

down:
	$(DOCKER_COMPOSE) down

restart:
	$(DOCKER_COMPOSE) restart

logs:
	$(DOCKER_COMPOSE) logs -f

shell:
	$(DOCKER_COMPOSE) exec app bash

# Laravel commands
.PHONY: install migrate seed fresh test artisan composer npm
install:
	$(DOCKER_COMPOSE) exec app composer install
	$(DOCKER_COMPOSE) exec app npm install

migrate:
	$(DOCKER_COMPOSE) exec app php artisan migrate

seed:
	$(DOCKER_COMPOSE) exec app php artisan db:seed

fresh:
	$(DOCKER_COMPOSE) exec app php artisan migrate:fresh --seed

test:
	$(DOCKER_COMPOSE) exec app php artisan test

artisan:
	$(DOCKER_COMPOSE) exec app php artisan $(cmd)

composer:
	$(DOCKER_COMPOSE) exec app composer $(cmd)

npm:
	$(DOCKER_COMPOSE) exec app npm $(cmd)

# Database commands
.PHONY: db-shell db-dump db-restore
db-shell:
	$(DOCKER_COMPOSE) exec db mysql -u laravel -psecret uts_kepl

db-dump:
	$(DOCKER_COMPOSE) exec db mysqldump -u laravel -psecret uts_kepl > backup.sql

db-restore:
	$(DOCKER_COMPOSE) exec -T db mysql -u laravel -psecret uts_kepl < backup.sql

# Cleanup commands
.PHONY: clean clean-all
clean:
	docker system prune -f

clean-all:
	docker system prune -a -f
	docker volume prune -f