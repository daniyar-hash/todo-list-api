Простое REST API для управления задачами на чистом PHP.


## Требования
- PHP 7.2+
- MySQL 5.7+ или SQLite
- Веб-сервер (Apache/Nginx) или встроенный PHP-сервер

##  Быстрый старт

1. Клонируйте репозиторий:
bash
git clone https://github.com/daniyar-hash/todo-list-api.git
cd todo-list-api

Настройте базу данных
DB_TYPE=mysql
DB_HOST=localhost
DB_NAME=todo_list
DB_USER=root
DB_PASS=

Запустите сервер:
php -S localhost:8000 -t public

Тестируйте API:
bash
# Создать задачу
curl -X POST http://localhost:8000/tasks \
  -H "Content-Type: application/json" \
  -d '{"title":"Моя задача", "description":"Описание"}'

# Получить все задачи
curl http://localhost:8000/tasks

