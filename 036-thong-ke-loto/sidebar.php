<?php
defined('ABSPATH') || exit;
?>
<aside class="s158-edge" aria-label="Cột phụ">
    <?php
    echo s158_section('Đọc tiếp', s158_post_grid(s158_posts(5, '', 1), 's158-articles-slim'));
    dynamic_sidebar('s158-edge');
    ?>
</aside>
