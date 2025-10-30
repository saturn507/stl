### Код на Laravel 12 (PHP 8.2+) и MySQL 8+.

1. Переименовать файл .env.example в .env
2. В файле .env выполнить индивидуальные настройки для подключения к базе данных
3. Выполнить команды на локальной машине в корневой директории приложения
* composer install
* php artisan migrate
* php artisan db:seed --class=SlotSeeder
* php artisan serve

### По адресу http://127.0.0.1:8000 доступно тестируемое приложение.

### Реализованные маршруты :
* GET http://127.0.0.1:8000/api/slots/availability  - Получение доступных слотов
* POST http://127.0.0.1:8000/api/slots/1/hold - Создание холда
* POST http://127.0.0.1:8000/api/holds/1/confirm - Подтверждение холда
* DELETE http://127.0.0.1:8000/api/holds/1 - Отмена холда

### Примеры curl запросов.

* curl --location 'http://127.0.0.1:8000/api/slots/availability'

* curl --location --request POST 'http://127.0.0.1:8000/api/slots/1/hold' --header 'Idempotency-Key: 12345'

* curl --location --request POST 'http://127.0.0.1:8000/api/holds/1/confirm' --header 'Idempotency-Key: 12345'

* curl --location --request DELETE 'http://127.0.0.1:8000/api/holds/1' --header 'Idempotency-Key: 12345'


