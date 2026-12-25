<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S299_SITE['load'] as $s299_file) {
    require_once __DIR__ . '/inc/' . $s299_file . '.php';
}
unset($s299_file);
