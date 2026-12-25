<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (BZVO_SITE['load'] as $bzvo_file) {
    require_once __DIR__ . '/inc/' . $bzvo_file . '.php';
}
unset($bzvo_file);
