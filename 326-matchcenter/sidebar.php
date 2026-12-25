<?php
defined('ABSPATH') || exit;
?>
<aside class="s210-lateral" aria-label="Cột phụ">
    <?php
    echo s210_section('Đọc tiếp', s210_post_grid(s210_posts(5, '', 1), 's210-writings-slim'));
    dynamic_sidebar('s210-lateral');
    ?>
</aside>
