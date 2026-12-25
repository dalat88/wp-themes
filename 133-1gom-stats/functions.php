<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GOST_SITE['load'] as $gost_file) {
    require_once __DIR__ . '/inc/' . $gost_file . '.php';
}
unset($gost_file);
