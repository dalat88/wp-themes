<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S258_SITE['load'] as $s258_file) {
    require_once __DIR__ . '/inc/' . $s258_file . '.php';
}
unset($s258_file);
