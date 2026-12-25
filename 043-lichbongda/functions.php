<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S211_SITE['load'] as $s211_file) {
    require_once __DIR__ . '/inc/' . $s211_file . '.php';
}
unset($s211_file);
