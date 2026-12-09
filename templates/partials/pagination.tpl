{if $pagination->totalPages > 1}
    <nav class="pagination">
        {if $pagination->page > 1}
            <a class="pagination__link" href="?sort={$sort->value}&page={$pagination->page - 1}">&larr;</a>
        {/if}

        {for $i = 1 to $pagination->totalPages}
            {if $i === $pagination->page}
                <span class="pagination__link pagination__link--active">{$i}</span>
            {else}
                <a class="pagination__link" href="?sort={$sort->value}&page={$i}">{$i}</a>
            {/if}
        {/for}

        {if $pagination->page < $pagination->totalPages}
            <a class="pagination__link" href="?sort={$sort->value}&page={$pagination->page + 1}">&rarr;</a>
        {/if}
    </nav>
{/if}
