{extends file="layout.tpl"}

{block name=title}{$post.title}{/block}

{block name=content}
    <article class="post">
        <h1 class="post__title">{$post.title}</h1>

        <div class="post__meta">
            <time datetime="{$post.published_at}">{$post.published_at|date_format:"%d.%m.%Y"}</time>
            <span>Просмотров: {$post.views}</span>
        </div>

        <ul class="post__categories">
            {foreach $categories as $category}
                <li><a class="tag" href="/category/{$category.id}">{$category.name}</a></li>
            {/foreach}
        </ul>

        <img class="post__image" src="{$post.image}" alt="{$post.title}">

        <p class="post__description">{$post.description}</p>

        <div class="post__content">
            {foreach $paragraphs as $paragraph}
                <p>{$paragraph}</p>
            {/foreach}
        </div>
    </article>

    {if $similar}
        <section class="similar">
            <h2>Похожие статьи</h2>
            <div class="post-grid">
                {foreach $similar as $item}
                    {include file="partials/post-card.tpl" post=$item}
                {/foreach}
            </div>
        </section>
    {/if}
{/block}
