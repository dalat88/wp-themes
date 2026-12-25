<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CKGD_SITE['load'] as $ckgd_file) {
    require_once __DIR__ . '/inc/' . $ckgd_file . '.php';
}
unset($ckgd_file);
