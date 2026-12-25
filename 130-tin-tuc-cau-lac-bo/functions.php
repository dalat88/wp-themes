<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S148_SITE['load'] as $s148_file) {
    require_once __DIR__ . '/inc/' . $s148_file . '.php';
}
unset($s148_file);
