<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S261_SITE['load'] as $s261_file) {
    require_once __DIR__ . '/inc/' . $s261_file . '.php';
}
unset($s261_file);
