<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S195_SITE['load'] as $s195_file) {
    require_once __DIR__ . '/inc/' . $s195_file . '.php';
}
unset($s195_file);
