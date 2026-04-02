# WB API

## Установка

1. Клонировать репозиторий
2. `composer install`
3. `cp .env.example .env`
4. Настроить .env файл
5. `php artisan key:generate`
6. `php artisan migrate`
7. `php artisan serve`

## Команды

## cmd
# Импорт продаж
php artisan ImportSales:command YYYY-MM-DD YYYY-MM-DD

# Импорт выгрузки
php artisan ImportStocks:command

# Импорт доходов
php artisan ImportIncomes:command YYYY-MM-DD YYYY-MM-DD

# Импорт заказов
php artisan ImportOrders:command YYYY-MM-DD YYYY-MM-DD


## Альтернативный путь загрузки данных

Запустить локальный сервер и перейти по ссылке адрес/api/маршрут (пример http://127.0.0.1:8000/api/маршрут)

Маршруты указаны в routes/api.php

## Структура БД

- `sales` - продажи
- `stocks` - остатки
- `incomes` - доходы  
- `orders` - заказы
