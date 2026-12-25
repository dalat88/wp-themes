<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (CK_SITE['load'] as $ck_file) {
    require_once __DIR__ . '/inc/' . $ck_file . '.php';
}
unset($ck_file);
