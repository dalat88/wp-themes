<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S256_SITE['load'] as $s256_file) {
    require_once __DIR__ . '/inc/' . $s256_file . '.php';
}
unset($s256_file);
