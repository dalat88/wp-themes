<?php
defined('ABSPATH') || exit;
?>
<aside class="s163-flank" aria-label="Cột phụ">
    <?php
    echo s163_section('Đọc tiếp', s163_post_grid(s163_posts(5, '', 1), 's163-articles-slim'));
    dynamic_sidebar('s163-flank');
    ?>
</aside>
