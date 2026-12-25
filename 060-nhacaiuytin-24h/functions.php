<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (NCH_SITE['load'] as $nch_file) {
    require_once __DIR__ . '/inc/' . $nch_file . '.php';
}
unset($nch_file);
