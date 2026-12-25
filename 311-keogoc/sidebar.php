<?php
defined('ABSPATH') || exit;
?>
<aside class="s228-sidepart" aria-label="Cột phụ">
    <?php
    echo s228_section('Đọc tiếp', s228_post_grid(s228_posts(5, '', 1), 's228-articles-slim'));
    dynamic_sidebar('s228-sidepart');
    ?>
</aside>
