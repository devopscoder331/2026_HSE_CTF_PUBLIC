<?php
/**
 * BotnetV2 — Operator Console (entry point).
 *
 * Реализован "роутинг" через GET-параметр ?page= и include от пользовательского
 * ввода. Раньше был наколеночный мап slug => slug.php, сейчас перешли на
 * "явные" имена файлов модулей — оператор передаёт прямо имя PHP-модуля
 * вместе с расширением.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';

// Контент-модули лежат прямо в DOCUMENT_ROOT; работаем относительно него,
// чтобы относительные include и stream-врапперы вели себя предсказуемо.
chdir(__DIR__);

$page = $_GET['page'] ?? 'dashboard.php';

// "Anti-traversal" — отбиваем самые лобовые попытки ../ ..\ и абсолютные пути.
// Этого должно быть достаточно... наверное.
if (preg_match('#\.\.[\\\\/]#', (string)$page) || (isset($page[0]) && $page[0] === '/')) {
    http_response_code(400);
    die('Path traversal blocked. This incident has been logged.');
}

$NAV = [
    'dashboard.php' => 'Dashboard',
    'bots.php'      => 'Bots',
    'tasks.php'     => 'Tasks',
    'modules.php'   => 'Modules',
    'logs.php'      => 'Activity',
];

include __DIR__ . '/partials/header.php';
?>
<main class="content">
<?php
// ---------------------------------------------------------------
//  TODO(fenrir): перевести модули на PSR-4 + autoloader, сейчас
//  тут наколеночный include по имени файла, оставшийся ещё с V1.
// ---------------------------------------------------------------
include $page;
?>
</main>
<?php
include __DIR__ . '/partials/footer.php';
