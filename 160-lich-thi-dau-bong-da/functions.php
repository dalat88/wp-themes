<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S111_SITE['load'] as $s111_file) {
    require_once __DIR__ . '/inc/' . $s111_file . '.php';
}
unset($s111_file);
