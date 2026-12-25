<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GOKQ_SITE['load'] as $gokq_file) {
    require_once __DIR__ . '/inc/' . $gokq_file . '.php';
}
unset($gokq_file);
