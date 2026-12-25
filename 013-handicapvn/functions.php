<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S224_SITE['load'] as $s224_file) {
    require_once __DIR__ . '/inc/' . $s224_file . '.php';
}
unset($s224_file);
