# Book Store API

REST API бэкенд для интернет-магазина книг на базе Laravel, PostgreSQL и Redis.


## Быстрый старт (Docker)

1. **Создайте файл окружения:**
   ```bash
   cd book-store
   cp .env.example .env
   ```

2. **Соберите и запустите контейнеры:**
   ```bash
   docker compose up -d --build
   ```

3. **Установите зависимости, сгенерируйте ключ приложения и настройте хранилище:**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan storage:link
   ```

4. **Запустите миграции и наполните базу тестовыми данными:**
   ```bash
   docker compose exec app php artisan migrate --seed
   ```

---

## Полезные ссылки и команды

* **API документация (Scramble):** `http://localhost/docs/api`
* **Мониторинг очередей (Horizon):** `http://localhost/horizon`
* **Панель отладки (Telescope):** `http://localhost/telescope`
* **Панель администратора (Filament):** `http://localhost/admin`

### Проверка качества кода и тесты

```bash
# Запуск Feature-тестов (Pest)
docker compose exec app composer test

# Статический анализ кода (PHPStan / Larastan)
docker compose exec app composer phpstan

# Проверка стиля кода (Laravel Pint)
docker compose exec app composer pint:test
```
