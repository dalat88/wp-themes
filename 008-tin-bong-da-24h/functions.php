<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S141_SITE['load'] as $s141_file) {
    require_once __DIR__ . '/inc/' . $s141_file . '.php';
}
unset($s141_file);
