<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BZQG_SITE['load'] as $bzqg_file) {
    require_once __DIR__ . '/inc/' . $bzqg_file . '.php';
}
unset($bzqg_file);
