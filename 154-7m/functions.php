<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SM_SITE['load'] as $sm_file) {
    require_once __DIR__ . '/inc/' . $sm_file . '.php';
}
unset($sm_file);
