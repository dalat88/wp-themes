<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SVKQ_SITE['load'] as $svkq_file) {
    require_once __DIR__ . '/inc/' . $svkq_file . '.php';
}
unset($svkq_file);
