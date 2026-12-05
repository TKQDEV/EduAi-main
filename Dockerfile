FROM php:8.3-cli

# Thư viện hệ thống + extension PHP cần cho Laravel, Excel, PDF, ảnh
RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip curl ca-certificates \
        libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libicu-dev libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql zip gd intl bcmath exif pcntl \
    && curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Cấu hình PHP cho upload video/ảnh
RUN { \
        echo "upload_max_filesize=512M"; \
        echo "post_max_size=512M"; \
        echo "memory_limit=512M"; \
        echo "max_execution_time=300"; \
        echo "date.timezone=Asia/Ho_Chi_Minh"; \
        echo "opcache.enable=1"; \
        echo "opcache.enable_cli=1"; \
        echo "opcache.validate_timestamps=1"; \
        echo "opcache.revalidate_freq=2"; \
        echo "opcache.memory_consumption=256"; \
        echo "opcache.max_accelerated_files=30000"; \
        echo "realpath_cache_ttl=600"; \
    } > /usr/local/etc/php/conf.d/eduverse.ini

# Chạy bằng user thường để file tạo ra không bị khoá quyền root (Linux)
ARG UID=1000
ARG GID=1000
RUN groupadd -g ${GID} app && useradd -u ${UID} -g app -m -s /bin/bash app

WORKDIR /var/www/html
USER app

EXPOSE 8000 5173
