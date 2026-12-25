<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S184_SITE['load'] as $s184_file) {
    require_once __DIR__ . '/inc/' . $s184_file . '.php';
}
unset($s184_file);
