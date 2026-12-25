<?php
defined( 'ABSPATH' ) || exit;
require ck_is_sk_post( get_queried_object_id() ) ? CK_DIR . '/templates/sk-single.php' : CK_DIR . '/page.php';
