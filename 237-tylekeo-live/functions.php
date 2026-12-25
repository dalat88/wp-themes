<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (TLL_SITE['load'] as $tll_file) {
    require_once __DIR__ . '/inc/' . $tll_file . '.php';
}
unset($tll_file);
