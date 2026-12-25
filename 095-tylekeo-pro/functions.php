<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (TLP_SITE['load'] as $tlp_file) {
    require_once __DIR__ . '/inc/' . $tlp_file . '.php';
}
unset($tlp_file);
