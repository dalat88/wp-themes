<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (TYL_SITE['load'] as $tyl_file) {
    require_once __DIR__ . '/inc/' . $tyl_file . '.php';
}
unset($tyl_file);
