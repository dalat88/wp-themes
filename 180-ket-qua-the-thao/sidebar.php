<?php
defined('ABSPATH') || exit;
?>
<aside class="s198-wing" aria-label="Cột phụ">
    <?php
    echo s198_section('Đọc tiếp', s198_post_grid(s198_posts(5, '', 1), 's198-newslist-slim'));
    dynamic_sidebar('s198-wing');
    ?>
</aside>
