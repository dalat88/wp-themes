<?php
defined('ABSPATH') || exit;
?>
<aside class="s257-flank" aria-label="Cột phụ">
    <?php
    echo s257_section('Đọc tiếp', s257_post_grid(s257_posts(5, '', 1), 's257-newslist-slim'));
    dynamic_sidebar('s257-flank');
    ?>
</aside>
