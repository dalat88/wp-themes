<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GOLI_SITE['load'] as $goli_file) {
    require_once __DIR__ . '/inc/' . $goli_file . '.php';
}
unset($goli_file);
