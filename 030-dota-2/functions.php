<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S185_SITE['load'] as $s185_file) {
    require_once __DIR__ . '/inc/' . $s185_file . '.php';
}
unset($s185_file);
