<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S183_SITE['load'] as $s183_file) {
    require_once __DIR__ . '/inc/' . $s183_file . '.php';
}
unset($s183_file);
