<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNC_SITE['load'] as $knc_file) {
    require_once __DIR__ . '/inc/' . $knc_file . '.php';
}
unset($knc_file);
