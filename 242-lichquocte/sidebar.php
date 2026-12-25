<?php
defined('ABSPATH') || exit;
?>
<aside class="s217-lateral" aria-label="Cột phụ">
    <?php
    echo s217_section('Đọc tiếp', s217_post_grid(s217_posts(5, '', 1), 's217-articles-slim'));
    dynamic_sidebar('s217-lateral');
    ?>
</aside>
