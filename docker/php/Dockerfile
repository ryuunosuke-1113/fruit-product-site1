FROM php:8.2-fpm

# 必要パッケージ
RUN apt-get update && apt-get install -y \
  git unzip libzip-dev libonig-dev libpng-dev curl \
  && docker-php-ext-install pdo_mysql mbstring zip gd

# Node.js 追加（←これが重要）
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
  && apt-get install -y nodejs

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www
