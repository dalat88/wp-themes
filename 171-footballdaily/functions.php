<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S260_SITE['load'] as $s260_file) {
    require_once __DIR__ . '/inc/' . $s260_file . '.php';
}
unset($s260_file);
