<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKKQ_SITE['load'] as $skkq_file) {
    require_once __DIR__ . '/inc/' . $skkq_file . '.php';
}
unset($skkq_file);
