<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDVN_SITE['load'] as $bdvn_file) {
    require_once __DIR__ . '/inc/' . $bdvn_file . '.php';
}
unset($bdvn_file);
