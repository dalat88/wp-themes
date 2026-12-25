<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SMN_SITE['load'] as $smn_file) {
    require_once __DIR__ . '/inc/' . $smn_file . '.php';
}
unset($smn_file);
