<?php
define('BASE_URL', '/dental-clinic/public');
define('ROOT_PATH', dirname(__DIR__));
define('VIEW_PATH', ROOT_PATH . '/views');

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }