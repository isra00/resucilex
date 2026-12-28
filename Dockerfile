FROM dunglas/frankenphp:1-php8.5-bookworm

RUN install-php-extensions \
	pdo_mysql \
	gd \
	intl \
	zip \
	opcache \
    pcntl

RUN apt update && apt install -y default-mysql-client

COPY . /app

ENTRYPOINT ["php", "artisan", "octane:frankenphp"]