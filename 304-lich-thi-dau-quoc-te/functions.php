<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S114_SITE['load'] as $s114_file) {
    require_once __DIR__ . '/inc/' . $s114_file . '.php';
}
unset($s114_file);
