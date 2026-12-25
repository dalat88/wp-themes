<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S288_SITE['load'] as $s288_file) {
    require_once __DIR__ . '/inc/' . $s288_file . '.php';
}
unset($s288_file);
