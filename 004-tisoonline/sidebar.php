<?php
defined('ABSPATH') || exit;
?>
<aside class="s208-flank" aria-label="Cột phụ">
    <?php
    echo s208_section('Đọc tiếp', s208_post_grid(s208_posts(5, '', 1), 's208-articles-slim'));
    dynamic_sidebar('s208-flank');
    ?>
</aside>
