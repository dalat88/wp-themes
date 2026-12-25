<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S106_SITE['load'] as $s106_file) {
    require_once __DIR__ . '/inc/' . $s106_file . '.php';
}
unset($s106_file);
