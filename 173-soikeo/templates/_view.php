<?php
defined('ABSPATH') || exit;
(static function (string $skb_template) {
    require $skb_template;
})(skb_view_file(skb_ctx()['view']));
