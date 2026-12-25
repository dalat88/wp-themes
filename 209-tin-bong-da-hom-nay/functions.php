<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S142_SITE['load'] as $s142_file) {
    require_once __DIR__ . '/inc/' . $s142_file . '.php';
}
unset($s142_file);
