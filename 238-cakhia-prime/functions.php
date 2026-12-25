<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CKPR_SITE['load'] as $ckpr_file) {
    require_once __DIR__ . '/inc/' . $ckpr_file . '.php';
}
unset($ckpr_file);
