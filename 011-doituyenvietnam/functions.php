<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S292_SITE['load'] as $s292_file) {
    require_once __DIR__ . '/inc/' . $s292_file . '.php';
}
unset($s292_file);
