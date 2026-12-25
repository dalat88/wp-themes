<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (TSH_SITE['load'] as $tsh_file) {
    require_once __DIR__ . '/inc/' . $tsh_file . '.php';
}
unset($tsh_file);
