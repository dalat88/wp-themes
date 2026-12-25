<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (NCT_SITE['load'] as $nct_file) {
    require_once __DIR__ . '/inc/' . $nct_file . '.php';
}
unset($nct_file);
