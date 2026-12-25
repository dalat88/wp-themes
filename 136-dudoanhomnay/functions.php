<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S237_SITE['load'] as $s237_file) {
    require_once __DIR__ . '/inc/' . $s237_file . '.php';
}
unset($s237_file);
