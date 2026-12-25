<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S160_SITE['load'] as $s160_file) {
    require_once __DIR__ . '/inc/' . $s160_file . '.php';
}
unset($s160_file);
