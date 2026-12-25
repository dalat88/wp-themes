<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (UTRA_SITE['load'] as $utra_file) {
    require_once __DIR__ . '/inc/' . $utra_file . '.php';
}
unset($utra_file);
