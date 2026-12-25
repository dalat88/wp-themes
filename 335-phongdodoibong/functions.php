<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S289_SITE['load'] as $s289_file) {
    require_once __DIR__ . '/inc/' . $s289_file . '.php';
}
unset($s289_file);
