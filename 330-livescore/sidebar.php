<?php
defined('ABSPATH') || exit;
?>
<aside class="s101-flank" aria-label="Cột phụ">
    <?php
    echo s101_section('Đọc tiếp', s101_post_grid(s101_posts(5, '', 1), 's101-articles-slim'));
    dynamic_sidebar('s101-flank');
    ?>
</aside>
