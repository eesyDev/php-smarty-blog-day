{extends file="layout.tpl"}

{block name=title}Страница не найдена{/block}

{block name=content}
    <div class="error-page">
        <h1>404</h1>
        <p>Такой страницы нет.</p>
        <a class="button" href="/">На главную</a>
    </div>
{/block}
