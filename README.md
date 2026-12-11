# Блог на PHP + Smarty + MySQL

Простой блог с категориями и статьями на чистом PHP без фреймворков.

**Стек:** PHP 8.3, Smarty 5, MySQL 8, SCSS, Docker (nginx + php-fpm).

## Запуск

```bash
git clone https://github.com/eesyDev/php-smarty-blog.git
cd php-smarty-blog
docker compose up -d --build
docker compose exec php php database/seed.php
```

Сайт: http://localhost:8080

При старте автоматически:
- MySQL создаёт таблицы из `database/schema.sql`;
- контейнер `php` выполняет `composer install`;
- контейнер `assets` собирает SCSS в `public/css/main.css`.

### Полезные команды

```bash
# Перезаполнить базу (можно указать количество статей)
docker compose exec php php database/seed.php --posts=60

# Пересобрать стили
docker compose run --rm assets

# Пересоздать базу с нуля (схема применится заново)
docker compose down -v && docker compose up -d
```

MySQL доступен снаружи на `localhost:3310` (blog / secret).

## Страницы

| URL | Что делает |
|---|---|
| `/` | Категории, в которых есть статьи, по 3 последних поста и кнопка «Все статьи» |
| `/category/{id}?sort=date\|views&page=N` | Название, описание и список статей категории с сортировкой и пагинацией |
| `/post/{id}` | Статья целиком, её категории и 3 похожие статьи; при открытии увеличивается счётчик просмотров |

## Структура проекта

```
├── database/
│   ├── schema.sql          # схема БД
│   └── seed.php            # сидер (CLI)
├── docker/                 # Dockerfile PHP и конфиг nginx
├── public/                 # document root: только index.php и статика
│   └── index.php           # единая точка входа, регистрация маршрутов
├── scss/                   # исходники стилей (BEM)
├── src/
│   ├── Core/               # Router, View (Smarty), Database (PDO), Pagination
│   ├── Controller/         # Home, Category, Post
│   └── Repository/         # весь SQL: CategoryRepository, PostRepository, PostSort
└── templates/              # Smarty-шаблоны: layout, страницы, partials
```

Поток запроса: nginx → `public/index.php` → `Router` → контроллер → репозиторий (SQL) → `View` (Smarty).

## База данных

- `categories` — категории;
- `posts` — статьи (`image`, `title`, `description`, `content`, `views`, `published_at`);
- `post_category` — связь многие-ко-многим: статья может быть в нескольких категориях.

Индексы: `posts.published_at` и `posts.views` — для сортировки; составной PK `(post_id, category_id)` и отдельный индекс `category_id` — для выборок в обе стороны. Внешние ключи с `ON DELETE CASCADE`.

## Решения

- **Главная одним запросом.** Последние 3 статьи каждой категории выбираются через оконную функцию `ROW_NUMBER() OVER (PARTITION BY category_id ...)` — без отдельного запроса на каждую категорию (N+1).
- **Сортировка через белый список.** `ORDER BY` нельзя параметризовать, поэтому допустимые варианты описаны в enum `PostSort`, а пользовательский ввод только выбирает один из них.
- **Пагинация.** `LIMIT/OFFSET` + `COUNT(*)`; некорректный или выходящий за диапазон номер страницы приводится к ближайшему допустимому.
- **Похожие статьи** — статьи с наибольшим числом общих категорий, при равенстве — более свежие.
- **Просмотры** увеличиваются атомарно на стороне БД: `UPDATE posts SET views = views + 1`.
- **Безопасность.** Все запросы — prepared statements (`EMULATE_PREPARES = false`), в Smarty включено автоэкранирование, document root — только `public/`. Несуществующие страницы отдают 404.
- **Изображения** в сидере — ссылки на picsum.photos, в БД хранится путь/URL.
