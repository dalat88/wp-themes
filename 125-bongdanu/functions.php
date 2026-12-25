<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S297_SITE['load'] as $s297_file) {
    require_once __DIR__ . '/inc/' . $s297_file . '.php';
}
unset($s297_file);
