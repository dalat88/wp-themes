<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CKLI_SITE['load'] as $ckli_file) {
    require_once __DIR__ . '/inc/' . $ckli_file . '.php';
}
unset($ckli_file);
