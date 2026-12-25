<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S274_SITE['load'] as $s274_file) {
    require_once __DIR__ . '/inc/' . $s274_file . '.php';
}
unset($s274_file);
