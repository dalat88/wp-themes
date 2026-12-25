<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (TLK_SITE['load'] as $tlk_file) {
    require_once __DIR__ . '/inc/' . $tlk_file . '.php';
}
unset($tlk_file);
