# Article Service - FullStack приложение

Тестовое веб-приложение для управления статьями и комментариями с использованием Laravel (бэкенд) и Vue 3 (фронтенд).

## 🚀 Быстрый старт

### Предварительные требования
- Docker Desktop
- Docker Compose
- Git

### Запуск приложения

1. **Клонируйте репозиторий**
```bash
git clone https://github.com/ShakhGani/Test-Laravel--Article--Comments.git
cd <папка-проекта>
```

2. **Запустите Docker контейнеры**
```bash
docker-compose up -d
```

3. **Выполните миграции базы данных**
```bash
docker-compose exec backend php artisan migrate
```

4. **Приложение готово к использованию**

   - **Фронтенд**: http://localhost:3001
   - **Бэкенд API**: http://localhost:8000
   - **База данных**: PostgreSQL на порту 5432

## 📁 Структура проекта

```
project/
├── backend/          # Laravel API
├── frontend/         # Vue 3 приложение
├── docker-compose.yml
└── README.md
```

## 🛠 Технологии

### Бэкенд
- **Laravel 10** - PHP фреймворк
- **PostgreSQL** - база данных
- **Docker** - контейнеризация

### Фронтенд
- **Vue 3** - фреймворк
- **Vue Router** - маршрутизация
- **Vite** - сборка проекта
- **Axios** - HTTP клиент

## 📊 API Endpoints

### Статьи
- `GET /api/articles` - список всех статей
- `POST /api/articles` - создать статью
- `GET /api/articles/{id}` - получить статью с комментариями
- `PUT /api/articles/{id}` - обновить статью
- `DELETE /api/articles/{id}` - удалить статью

### Комментарии
- `POST /api/articles/{id}/comments` - добавить комментарий
- `DELETE /api/comments/{id}` - удалить комментарий

## 🗃 Модели данных

### Статья (Article)
```php
id: integer
title: string(255)
content: text
author: string(100)
created_at: timestamp
updated_at: timestamp
```

### Комментарий (Comment)
```php
id: integer
article_id: foreign key
author: string(100)
text: text
created_at: timestamp
updated_at: timestamp
```

## 🎯 Функциональность

- ✅ Создание, редактирование, удаление статей
- ✅ Просмотр статей с комментариями
- ✅ Добавление и удаление комментариев
- ✅ Валидация данных
- ✅ Обработка ошибок
- ✅ Адаптивный интерфейс

## 🔧 Команды управления

### Работа с Docker
```bash
# Запуск контейнеров
docker-compose up -d

# Остановка контейнеров
docker-compose down

# Просмотр логов
docker-compose logs backend
docker-compose logs frontend

# Пересборка образов
docker-compose up -d --build
```

### Команды бэкенда
```bash
# Вход в контейнер бэкенда
docker-compose exec backend bash

# Выполнение миграций
docker-compose exec backend php artisan migrate

# Создание миграции
docker-compose exec backend php artisan make:migration create_table_name

# Запуск тестов
docker-compose exec backend php artisan test
```

## 📝 Дополнительная информация

### Переменные окружения
Файл `backend/.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=article_db
DB_USERNAME=article_user
DB_PASSWORD=article_password
```