<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNI_SITE['load'] as $kni_file) {
    require_once __DIR__ . '/inc/' . $kni_file . '.php';
}
unset($kni_file);
