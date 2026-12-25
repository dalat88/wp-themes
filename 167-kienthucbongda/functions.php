<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S298_SITE['load'] as $s298_file) {
    require_once __DIR__ . '/inc/' . $s298_file . '.php';
}
unset($s298_file);
