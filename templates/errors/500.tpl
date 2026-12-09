{extends file="layout.tpl"}

{block name=title}Ошибка сервера{/block}

{block name=content}
    <div class="error-page">
        <h1>500</h1>
        <p>Что-то пошло не так. Попробуйте позже.</p>
        <a class="button" href="/">На главную</a>
    </div>
{/block}
