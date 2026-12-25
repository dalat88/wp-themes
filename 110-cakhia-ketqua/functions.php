<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CKKQ_SITE['load'] as $ckkq_file) {
    require_once __DIR__ . '/inc/' . $ckkq_file . '.php';
}
unset($ckkq_file);
