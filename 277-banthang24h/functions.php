<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S246_SITE['load'] as $s246_file) {
    require_once __DIR__ . '/inc/' . $s246_file . '.php';
}
unset($s246_file);
