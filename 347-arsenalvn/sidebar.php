<?php
defined('ABSPATH') || exit;
?>
<aside class="s273-wing" aria-label="Cột phụ">
    <?php
    echo s273_section('Đọc tiếp', s273_post_grid(s273_posts(5, '', 1), 's273-newslist-slim'));
    dynamic_sidebar('s273-wing');
    ?>
</aside>
