<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S117_SITE['load'] as $s117_file) {
    require_once __DIR__ . '/inc/' . $s117_file . '.php';
}
unset($s117_file);
