<?php
defined('ABSPATH') || exit;
?>
<aside class="s203-edge" aria-label="Cột phụ">
    <?php
    echo s203_section('Đọc tiếp', s203_post_grid(s203_posts(5, '', 1), 's203-newslist-slim'));
    dynamic_sidebar('s203-edge');
    ?>
</aside>
