<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (XS_SITE['load'] as $xs_file) {
    require_once __DIR__ . '/inc/' . $xs_file . '.php';
}
unset($xs_file);
