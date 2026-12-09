<article class="post-card">
    <a class="post-card__image" href="/post/{$post.id}">
        <img src="{$post.image}" alt="{$post.title}" loading="lazy">
    </a>
    <div class="post-card__body">
        <h3 class="post-card__title"><a href="/post/{$post.id}">{$post.title}</a></h3>
        <p class="post-card__description">{$post.description}</p>
        <div class="post-card__meta">
            <time datetime="{$post.published_at}">{$post.published_at|date_format:"%d.%m.%Y"}</time>
            <span>Просмотров: {$post.views}</span>
        </div>
    </div>
</article>
