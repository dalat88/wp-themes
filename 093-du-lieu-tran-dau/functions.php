<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S196_SITE['load'] as $s196_file) {
    require_once __DIR__ . '/inc/' . $s196_file . '.php';
}
unset($s196_file);
