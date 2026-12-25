<?php
defined('ABSPATH') || exit;
?>
<aside class="s170-wing" aria-label="Cột phụ">
    <?php
    echo s170_section('Đọc tiếp', s170_post_grid(s170_posts(5, '', 1), 's170-articles-slim'));
    dynamic_sidebar('s170-wing');
    ?>
</aside>
