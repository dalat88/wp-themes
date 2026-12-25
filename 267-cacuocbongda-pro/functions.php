<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CCP_SITE['load'] as $ccp_file) {
    require_once __DIR__ . '/inc/' . $ccp_file . '.php';
}
unset($ccp_file);
