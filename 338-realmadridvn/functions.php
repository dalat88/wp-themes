<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S276_SITE['load'] as $s276_file) {
    require_once __DIR__ . '/inc/' . $s276_file . '.php';
}
unset($s276_file);
