<?php
defined('ABSPATH') || exit;
?>
<aside class="s113-sidepart" aria-label="Cột phụ">
    <?php
    echo s113_section('Đọc tiếp', s113_post_grid(s113_posts(5, '', 1), 's113-articles-slim'));
    dynamic_sidebar('s113-sidepart');
    ?>
</aside>
