<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S231_SITE['load'] as $s231_file) {
    require_once __DIR__ . '/inc/' . $s231_file . '.php';
}
unset($s231_file);
