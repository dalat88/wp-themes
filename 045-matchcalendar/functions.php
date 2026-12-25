<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S213_SITE['load'] as $s213_file) {
    require_once __DIR__ . '/inc/' . $s213_file . '.php';
}
unset($s213_file);
