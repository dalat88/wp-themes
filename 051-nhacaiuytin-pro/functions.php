<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (NCP_SITE['load'] as $ncp_file) {
    require_once __DIR__ . '/inc/' . $ncp_file . '.php';
}
unset($ncp_file);
