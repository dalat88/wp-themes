<?php
defined('ABSPATH') || exit;
?>
<aside class="s166-edge" aria-label="Cột phụ">
    <?php
    echo s166_section('Đọc tiếp', s166_post_grid(s166_posts(5, '', 1), 's166-articles-slim'));
    dynamic_sidebar('s166-edge');
    ?>
</aside>
