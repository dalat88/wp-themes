<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S265_SITE['load'] as $s265_file) {
    require_once __DIR__ . '/inc/' . $s265_file . '.php';
}
unset($s265_file);
