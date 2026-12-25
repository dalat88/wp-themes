<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (XP_SITE['load'] as $xp_file) {
    require_once __DIR__ . '/inc/' . $xp_file . '.php';
}
unset($xp_file);
