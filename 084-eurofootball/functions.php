<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S269_SITE['load'] as $s269_file) {
    require_once __DIR__ . '/inc/' . $s269_file . '.php';
}
unset($s269_file);
