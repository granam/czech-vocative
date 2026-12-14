PHP ?= 8.5
PHP_VERSIONS := 7.4 8.0 8.1 8.2 8.3 8.4 8.5
# One vendor directory per PHP version, so switching versions needs no reinstall.
VAR_DIR = var/php-$(PHP)
DOCKER_RUN = docker run --rm --user $(shell id -u):$(shell id -g) --volume "$(CURDIR)":/app --workdir /app \
	--env COMPOSER_VENDOR_DIR=$(VAR_DIR)/vendor
# Composer runs in its own image (git and unzip included, which old Debian-based PHP images
# can no longer install) and resolves dependencies for the target PHP through platform.php.
COMPOSER_RUN = $(DOCKER_RUN) --env COMPOSER_HOME=/app/$(VAR_DIR)/composer-home \
	--env COMPOSER_CACHE_DIR=/app/var/composer-cache --env COMPOSER_ROOT_VERSION=dev-master composer:2

.PHONY: help install test test-all ecs ecs-fix phpstan rector static ci shell

help:
	@echo "make test PHP=8.4   run the tests on one PHP version (default $(PHP))"
	@echo "make test-all       run the tests on PHP $(PHP_VERSIONS)"
	@echo "make static         ECS, PHPStan and Rector (dry run) on PHP $(PHP)"
	@echo "make ecs-fix        fix the coding standard"
	@echo "make ci             everything CI runs: make static + make test-all"
	@echo "make shell PHP=7.4  open a shell in the PHP container"

install:
	$(COMPOSER_RUN) composer config --global platform.php $(PHP).99
	$(COMPOSER_RUN) composer update --no-interaction --no-progress --quiet

test: install
	$(DOCKER_RUN) php:$(PHP)-cli php $(VAR_DIR)/vendor/bin/phpunit

test-all:
	@for version in $(PHP_VERSIONS); do \
		echo "=== PHP $$version"; \
		$(MAKE) --no-print-directory test PHP=$$version || exit 1; \
	done

ecs: install
	$(DOCKER_RUN) php:$(PHP)-cli php $(VAR_DIR)/vendor/bin/ecs check --no-progress-bar

ecs-fix: install
	$(DOCKER_RUN) php:$(PHP)-cli php $(VAR_DIR)/vendor/bin/ecs check --fix --no-progress-bar

phpstan: install
	$(DOCKER_RUN) php:$(PHP)-cli php $(VAR_DIR)/vendor/bin/phpstan analyse --no-progress --memory-limit=1G

rector: install
	$(DOCKER_RUN) php:$(PHP)-cli php $(VAR_DIR)/vendor/bin/rector process --dry-run --no-progress-bar

static: ecs phpstan rector

ci: static test-all

shell:
	docker run --rm --interactive --tty --user $(shell id -u):$(shell id -g) --volume "$(CURDIR)":/app --workdir /app \
		--env COMPOSER_VENDOR_DIR=$(VAR_DIR)/vendor php:$(PHP)-cli bash
