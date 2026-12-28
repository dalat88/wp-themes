<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/../site.php';
require_once __DIR__ . '/lifecycle.php';
require_once __DIR__ . '/content.php';
require_once __DIR__ . '/menus.php';
require_once __DIR__ . '/templates.php';
require_once __DIR__ . '/pretty.php';
require_once __DIR__ . '/frontend.php';
require_once __DIR__ . '/visits.php';
require_once __DIR__ . '/work.php';
if (is_admin()) {
    require_once __DIR__ . '/admin.php';
    require_once __DIR__ . '/admin-content.php';
    require_once __DIR__ . '/admin-data.php';
}

require_once __DIR__ . '/google.php';
