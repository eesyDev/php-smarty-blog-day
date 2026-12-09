{extends file="layout.tpl"}

{block name=content}
    {foreach $categories as $category}
        <section class="category-section">
            <div class="category-section__header">
                <h2><a href="/category/{$category.id}">{$category.name}</a></h2>
                <a class="button" href="/category/{$category.id}">Все статьи</a>
            </div>
            <div class="post-grid">
                {foreach $category.posts as $post}
                    {include file="partials/post-card.tpl" post=$post}
                {/foreach}
            </div>
        </section>
    {foreachelse}
        <p>Статей пока нет. Запустите сидер: <code>php database/seed.php</code></p>
    {/foreach}
{/block}
