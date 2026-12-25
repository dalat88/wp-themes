<?php
defined('ABSPATH') || exit;
get_template_part('parts/post-loop', null, array('title' => is_home() && !is_front_page() ? single_post_title('', false) : 'Tin tức bóng đá'));
