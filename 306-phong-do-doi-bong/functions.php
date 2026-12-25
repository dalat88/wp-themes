<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S138_SITE['load'] as $s138_file) {
    require_once __DIR__ . '/inc/' . $s138_file . '.php';
}
unset($s138_file);
