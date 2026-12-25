<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CKTS_SITE['load'] as $ckts_file) {
    require_once __DIR__ . '/inc/' . $ckts_file . '.php';
}
unset($ckts_file);
