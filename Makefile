.PHONY: up down ssh build nginx.reload

DC := docker compose
DOCKER_T_FLAG = -T

DOCKER_COMPOSE_EXEC = ${DC} exec ${DOCKER_T_FLAG} --privileged --index=1
DOCKER_COMPOSE_EXEC_WWW = ${DOCKER_COMPOSE_EXEC} -w /var/www/html
DOCKER_COMPOSE_RUN = ${DC} run ${DOCKER_T_FLAG} -w /var/www/html

# Init project
init:
	@if [ ! -f '.env' ]; then \
		echo 'Copying .env file...'; \
		cp .env.example .env; \
	fi;
	@if [ ! -f 'docker-compose.yml' ]; then \
		echo 'Copying docker-compose.yml file...'; \
		cp docker-compose.override.yml docker-compose.yml; \
	fi;
	@echo ''
	@echo 'NOTE: Please check your configuration in ".env" before run.'
	@echo 'NOTE: Please check your configuration in "docker-compose.yml" before run.'
	@echo ''
	$(MAKE) build
	$(MAKE) up

# Docker up
up:
	${DC} up --force-recreate -d

# Docker down
down:
	${DC} down

# Docker exec
ssh:
	docker exec -it test_php_fpm bash

# Docker build
build:
	${DC} build

# Docker container reload nginx server
nginx.reload:
	docker exec test_nginx nginx -s reload

clear-cache:
	${DOCKER_COMPOSE_RUN} php-fpm /bin/bash -c "make cache-clear"