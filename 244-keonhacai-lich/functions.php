<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (KNLI_SITE['load'] as $knli_file) {
    require_once __DIR__ . '/inc/' . $knli_file . '.php';
}
unset($knli_file);
