{extends file="layout.tpl"}

{block name=title}{$category.name}{/block}

{block name=content}
    <div class="category-header">
        <h1>{$category.name}</h1>
        <p>{$category.description}</p>
    </div>

    <nav class="sort">
        <span>Сортировка:</span>
        {foreach $sorts as $option}
            <a class="sort__link{if $option === $sort} sort__link--active{/if}"
               href="?sort={$option->value}">{$option->label()}</a>
        {/foreach}
    </nav>

    <div class="post-grid">
        {foreach $posts as $post}
            {include file="partials/post-card.tpl" post=$post}
        {foreachelse}
            <p>В этой категории пока нет статей.</p>
        {/foreach}
    </div>

    {include file="partials/pagination.tpl" pagination=$pagination sort=$sort}
{/block}
