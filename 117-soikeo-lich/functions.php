<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SKLI_SITE['load'] as $skli_file) {
    require_once __DIR__ . '/inc/' . $skli_file . '.php';
}
unset($skli_file);
