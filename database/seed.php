<?php

declare(strict_types=1);

/**
 * Сидер: очищает таблицы и заполняет их тестовыми данными.
 *
 * Запуск: docker compose exec php php database/seed.php [--posts=40]
 */

use App\Core\Database;

require __DIR__ . '/../vendor/autoload.php';

if (PHP_SAPI !== 'cli') {
    exit('Run from the command line only.');
}

$postsCount = (int) (getopt('', ['posts::'])['posts'] ?? 40);

$categories = [
    ['Программирование', 'Статьи о языках, паттернах и чистом коде.'],
    ['Базы данных', 'Проектирование схем, индексы, оптимизация запросов.'],
    ['DevOps', 'Docker, CI/CD, мониторинг и всё, что между кодом и продакшеном.'],
    ['Дизайн', 'Интерфейсы, типографика и пользовательский опыт.'],
    ['Карьера', 'Собеседования, рост и работа в команде.'],
    // Категория без статей: на главной её быть не должно.
    ['Архив', 'Старые материалы. Пока пусто.'],
];

$titleStarts = ['Как', 'Почему', 'Зачем', 'Когда', 'Пять способов', 'Практическое руководство:'];
$titleTopics = [
    'писать читаемый код', 'выбирать индексы в MySQL', 'настроить Docker для PHP',
    'проводить код-ревью', 'проектировать REST API', 'работать с legacy-кодом',
    'ускорить медленный запрос', 'организовать структуру проекта', 'писать тесты',
    'выбрать шрифт для интерфейса', 'готовиться к собеседованию', 'не бояться рефакторинга',
];
$sentences = [
    'Это одна из тех тем, о которых стоит подумать заранее.',
    'На практике всё оказывается немного сложнее, чем в документации.',
    'Начнём с простого примера и постепенно усложним его.',
    'Главное — не пытаться решить все проблемы сразу.',
    'Хорошее решение обычно оказывается и самым простым.',
    'Стоит измерить результат, прежде чем что-то оптимизировать.',
    'Многие ошибки появляются из-за неявных допущений.',
    'Команда, которая договорилась о правилах, работает быстрее.',
    'Автоматизация экономит время только тогда, когда процесс уже понятен.',
    'Не забывайте, что код читают чаще, чем пишут.',
];

function paragraph(array $sentences, int $count): string
{
    $keys = (array) array_rand($sentences, $count);
    shuffle($keys);

    return implode(' ', array_map(fn (int $key): string => $sentences[$key], $keys));
}

$pdo = Database::connection();

// TRUNCATE не работает на таблицах, на которые ссылаются внешние ключи,
// поэтому на время очистки отключаем проверку.
$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
foreach (['post_category', 'posts', 'categories'] as $table) {
    $pdo->exec("TRUNCATE TABLE {$table}");
}
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

$pdo->beginTransaction();

$insertCategory = $pdo->prepare('INSERT INTO categories (name, description) VALUES (:name, :description)');
$categoryIds = [];
foreach ($categories as [$name, $description]) {
    $insertCategory->execute(['name' => $name, 'description' => $description]);
    $categoryIds[] = (int) $pdo->lastInsertId();
}
// Последняя категория («Архив») остаётся пустой.
$categoriesWithPosts = array_slice($categoryIds, 0, -1);

$insertPost = $pdo->prepare(
    'INSERT INTO posts (image, title, description, content, views, published_at)
     VALUES (:image, :title, :description, :content, :views, :published_at)'
);
$linkPost = $pdo->prepare('INSERT INTO post_category (post_id, category_id) VALUES (:post_id, :category_id)');

for ($i = 1; $i <= $postsCount; $i++) {
    $title = $titleStarts[array_rand($titleStarts)] . ' ' . $titleTopics[array_rand($titleTopics)];
    $content = implode("\n\n", array_map(
        fn (): string => paragraph($sentences, random_int(3, 6)),
        range(1, random_int(3, 6))
    ));

    $insertPost->execute([
        'image'        => "https://picsum.photos/seed/post{$i}/800/450",
        'title'        => $title,
        'description'  => paragraph($sentences, 2),
        'content'      => $content,
        'views'        => random_int(0, 5000),
        'published_at' => date('Y-m-d H:i:s', time() - random_int(0, 365 * 24 * 3600)),
    ]);
    $postId = (int) $pdo->lastInsertId();

    // У каждой статьи от одной до трёх категорий.
    $postCategories = (array) array_rand(array_flip($categoriesWithPosts), random_int(1, 3));
    foreach ($postCategories as $categoryId) {
        $linkPost->execute(['post_id' => $postId, 'category_id' => $categoryId]);
    }
}

$pdo->commit();

printf("Seeded %d categories and %d posts.\n", count($categoryIds), $postsCount);
