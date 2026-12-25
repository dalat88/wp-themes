<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BDKQ_SITE['load'] as $bdkq_file) {
    require_once __DIR__ . '/inc/' . $bdkq_file . '.php';
}
unset($bdkq_file);
