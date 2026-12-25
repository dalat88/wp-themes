<?php
defined('ABSPATH') || exit;
?>
<aside class="s297-sidepart" aria-label="Cột phụ">
    <?php
    echo s297_section('Đọc tiếp', s297_post_grid(s297_posts(5, '', 1), 's297-articles-slim'));
    dynamic_sidebar('s297-sidepart');
    ?>
</aside>
