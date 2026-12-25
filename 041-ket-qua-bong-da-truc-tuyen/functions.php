<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S103_SITE['load'] as $s103_file) {
    require_once __DIR__ . '/inc/' . $s103_file . '.php';
}
unset($s103_file);
