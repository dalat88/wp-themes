<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S112_SITE['load'] as $s112_file) {
    require_once __DIR__ . '/inc/' . $s112_file . '.php';
}
unset($s112_file);
