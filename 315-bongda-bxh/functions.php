<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDBH_SITE['load'] as $bdbh_file) {
    require_once __DIR__ . '/inc/' . $bdbh_file . '.php';
}
unset($bdbh_file);
