<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S107_SITE['load'] as $s107_file) {
    require_once __DIR__ . '/inc/' . $s107_file . '.php';
}
unset($s107_file);
