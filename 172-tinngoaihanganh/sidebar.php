<?php
defined('ABSPATH') || exit;
?>
<aside class="s255-beside" aria-label="Cột phụ">
    <?php
    echo s255_section('Đọc tiếp', s255_post_grid(s255_posts(5, '', 1), 's255-articles-slim'));
    dynamic_sidebar('s255-beside');
    ?>
</aside>
