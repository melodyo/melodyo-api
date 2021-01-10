# Melodyo API application

## Install
- Docker
```shell script
docker-compose up --build -d
docker-compose exec -T app composer install --prefer-dist --no-ansi --no-interaction --no-progress --no-scripts
docker-compose exec -T app php artisan key:generate
docker-compose exec -T app php artisan migrate
docker-compose exec -T app supervisord || true
```

- Whiteout Docker
```shell script
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```
