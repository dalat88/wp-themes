<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S234_SITE['load'] as $s234_file) {
    require_once __DIR__ . '/inc/' . $s234_file . '.php';
}
unset($s234_file);
