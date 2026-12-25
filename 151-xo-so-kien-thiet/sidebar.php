<?php
defined('ABSPATH') || exit;
?>
<aside class="s151-lateral" aria-label="Cột phụ">
    <?php
    echo s151_section('Đọc tiếp', s151_post_grid(s151_posts(5, '', 1), 's151-newslist-slim'));
    dynamic_sidebar('s151-lateral');
    ?>
</aside>
