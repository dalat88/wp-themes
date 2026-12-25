<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S226_SITE['load'] as $s226_file) {
    require_once __DIR__ . '/inc/' . $s226_file . '.php';
}
unset($s226_file);
