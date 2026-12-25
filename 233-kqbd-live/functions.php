<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KQL_SITE['load'] as $kql_file) {
    require_once __DIR__ . '/inc/' . $kql_file . '.php';
}
unset($kql_file);
