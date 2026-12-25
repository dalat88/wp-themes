<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SVST_SITE['load'] as $svst_file) {
    require_once __DIR__ . '/inc/' . $svst_file . '.php';
}
unset($svst_file);
