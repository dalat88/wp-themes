<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S127_SITE['load'] as $s127_file) {
    require_once __DIR__ . '/inc/' . $s127_file . '.php';
}
unset($s127_file);
