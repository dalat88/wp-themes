<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (NCU_SITE['load'] as $ncu_file) {
    require_once __DIR__ . '/inc/' . $ncu_file . '.php';
}
unset($ncu_file);
