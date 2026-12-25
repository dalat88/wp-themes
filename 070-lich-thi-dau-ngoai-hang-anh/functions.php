<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S115_SITE['load'] as $s115_file) {
    require_once __DIR__ . '/inc/' . $s115_file . '.php';
}
unset($s115_file);
