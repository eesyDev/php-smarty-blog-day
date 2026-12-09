<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

$smarty = new \Smarty\Smarty();
$smarty->setTemplateDir(__DIR__ . '/../templates');
$smarty->setCompileDir(__DIR__ . '/../templates_c');
$smarty->setEscapeHtml(true);

$smarty->assign('message', 'Hello from Smarty!');
$smarty->display('hello.tpl');
