FROM php:8.2-fpm-alpine

# install packages
RUN apk add --no-cache \
    nginx \
    postgresql-dev \
    libpng-dev \
    libxml2-dev \
    zip unzip curl \
    nodejs npm

# php extensions
RUN docker-php-ext-install pdo pdo_pgsql gd xml

# composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# copy project (IMPORTANT)
COPY . .


RUN ls -la resources/views || true

# install php deps
RUN composer install --optimize-autoloader --no-dev

# build frontend
RUN npm install && npm run build

# laravel folders
RUN mkdir -p storage/framework/{sessions,views,cache} \
    && mkdir -p storage/logs bootstrap/cache

# permissions
RUN chown -R www-data:www-data /var/www \
    && chmod -R 775 storage bootstrap/cache

# nginx config
RUN printf 'server {\n\
    listen 80;\n\
    index index.php index.html;\n\
    root /var/www/public;\n\
    location / {\n\
        try_files $uri $uri/ /index.php?$query_string;\n\
    }\n\
    location ~ \\.php$ {\n\
        fastcgi_pass 127.0.0.1:9000;\n\
        fastcgi_index index.php;\n\
        include fastcgi_params;\n\
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;\n\
    }\n\
}\n' > /etc/nginx/http.d/default.conf

EXPOSE 80

CMD ["sh", "-c", "php-fpm -D && nginx -g 'daemon off;'"]