<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S198_SITE['load'] as $s198_file) {
    require_once __DIR__ . '/inc/' . $s198_file . '.php';
}
unset($s198_file);
