<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S119_SITE['load'] as $s119_file) {
    require_once __DIR__ . '/inc/' . $s119_file . '.php';
}
unset($s119_file);
