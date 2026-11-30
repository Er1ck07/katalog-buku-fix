# Makefile for Laravel Book Catalog Docker operations
.PHONY: help build up down restart logs shell migrate test fresh

# Default target
help:
	@echo "Laravel Book Catalog - Docker Commands"
	@echo ""
	@echo "Production:"
	@echo "  make build       - Build production Docker image"
	@echo "  make up          - Start production containers"
	@echo "  make down        - Stop and remove containers"
	@echo "  make restart     - Restart containers"
	@echo "  make logs        - View container logs"
	@echo ""
	@echo "Development:"
	@echo "  make dev-build   - Build development Docker image"
	@echo "  make dev-up      - Start development containers"
	@echo "  make dev-down    - Stop development containers"
	@echo "  make dev-logs    - View development logs"
	@echo "  make dev-shell   - Open shell in development container"
	@echo ""
	@echo "Database:"
	@echo "  make migrate     - Run migrations in production"
	@echo "  make dev-migrate - Run migrations in development"
	@echo "  make fresh       - Fresh migrate with seed (production)"
	@echo "  make dev-fresh   - Fresh migrate with seed (development)"
	@echo ""
	@echo "Utilities:"
	@echo "  make shell       - Open shell in production container"
	@echo "  make test        - Run tests in production container"

# Production commands
build:
	docker-compose build --no-cache

up:
	docker-compose up -d

down:
	docker-compose down

restart:
	docker-compose restart

logs:
	docker-compose logs -f

shell:
	docker-compose exec app sh

migrate:
	docker-compose exec app php artisan migrate --force

fresh:
	docker-compose exec app php artisan migrate:fresh --force --seed

test:
	docker-compose exec app php artisan test

# Development commands
dev-build:
	docker-compose -f docker-compose.yml -f docker-compose.override.yml build --no-cache

dev-up:
	docker-compose -f docker-compose.yml -f docker-compose.override.yml up -d

dev-down:
	docker-compose -f docker-compose.yml -f docker-compose.override.yml down

dev-logs:
	docker-compose -f docker-compose.yml -f docker-compose.override.yml logs -f

dev-shell:
	docker-compose -f docker-compose.yml -f docker-compose.override.yml exec app sh

dev-migrate:
	docker-compose -f docker-compose.yml -f docker-compose.override.yml exec app php artisan migrate

dev-fresh:
	docker-compose -f docker-compose.yml -f docker-compose.override.yml exec app php artisan migrate:fresh --seed