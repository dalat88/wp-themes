<?php
defined('ABSPATH') || exit;
?>
<aside class="s131-beside" aria-label="Cột phụ">
    <?php
    echo s131_section('Đọc tiếp', s131_post_grid(s131_posts(5, '', 1), 's131-writings-slim'));
    dynamic_sidebar('s131-beside');
    ?>
</aside>
