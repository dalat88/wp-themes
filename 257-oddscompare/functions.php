<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S229_SITE['load'] as $s229_file) {
    require_once __DIR__ . '/inc/' . $s229_file . '.php';
}
unset($s229_file);
