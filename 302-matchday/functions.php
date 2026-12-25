<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (MD_SITE['load'] as $md_file) {
    require_once __DIR__ . '/inc/' . $md_file . '.php';
}
unset($md_file);
