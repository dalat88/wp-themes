<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S218_SITE['load'] as $s218_file) {
    require_once __DIR__ . '/inc/' . $s218_file . '.php';
}
unset($s218_file);
