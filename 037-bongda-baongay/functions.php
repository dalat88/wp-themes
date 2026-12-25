<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BZBA_SITE['load'] as $bzba_file) {
    require_once __DIR__ . '/inc/' . $bzba_file . '.php';
}
unset($bzba_file);
