<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S244_SITE['load'] as $s244_file) {
    require_once __DIR__ . '/inc/' . $s244_file . '.php';
}
unset($s244_file);
