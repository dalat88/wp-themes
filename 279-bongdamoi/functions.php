<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S252_SITE['load'] as $s252_file) {
    require_once __DIR__ . '/inc/' . $s252_file . '.php';
}
unset($s252_file);
