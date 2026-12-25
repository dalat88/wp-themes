<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S233_SITE['load'] as $s233_file) {
    require_once __DIR__ . '/inc/' . $s233_file . '.php';
}
unset($s233_file);
