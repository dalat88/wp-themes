<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S194_SITE['load'] as $s194_file) {
    require_once __DIR__ . '/inc/' . $s194_file . '.php';
}
unset($s194_file);
