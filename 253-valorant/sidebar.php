<?php
defined('ABSPATH') || exit;
?>
<aside class="s187-sidepart" aria-label="Cột phụ">
    <?php
    echo s187_section('Đọc tiếp', s187_post_grid(s187_posts(5, '', 1), 's187-newslist-slim'));
    dynamic_sidebar('s187-sidepart');
    ?>
</aside>
