<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (TLN_SITE['load'] as $tln_file) {
    require_once __DIR__ . '/inc/' . $tln_file . '.php';
}
unset($tln_file);
