<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (SMB_SITE['load'] as $smb_file) {
    require_once __DIR__ . '/inc/' . $smb_file . '.php';
}
unset($smb_file);
