<?php
defined('ABSPATH') || exit;
?>
<aside class="s215-beside" aria-label="Cột phụ">
    <?php
    echo s215_section('Đọc tiếp', s215_post_grid(s215_posts(5, '', 1), 's215-writings-slim'));
    dynamic_sidebar('s215-beside');
    ?>
</aside>
