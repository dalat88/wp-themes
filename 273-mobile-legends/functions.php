<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S189_SITE['load'] as $s189_file) {
    require_once __DIR__ . '/inc/' . $s189_file . '.php';
}
unset($s189_file);
