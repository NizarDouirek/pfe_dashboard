1. Copier project vers /var/www/laravel
2. Installer dependencies:
   composer install --no-dev

3. Configurer .env
4. php artisan key:generate
5. php artisan migrate --force

6. Configurer Nginx avec nginx.conf
7. Restart Nginx
<!-- Docker image  -->
1. docker-compose up -d --build
2. docker-compose exec app php artisan migrate --seed# pfe_dashboard
