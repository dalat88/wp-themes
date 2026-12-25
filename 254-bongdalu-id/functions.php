<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BLU_SITE['load'] as $blu_file) {
    require_once __DIR__ . '/inc/' . $blu_file . '.php';
}
unset($blu_file);
