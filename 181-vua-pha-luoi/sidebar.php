<?php
defined('ABSPATH') || exit;
?>
<aside class="s129-lateral" aria-label="Cột phụ">
    <?php
    echo s129_section('Đọc tiếp', s129_post_grid(s129_posts(5, '', 1), 's129-articles-slim'));
    dynamic_sidebar('s129-lateral');
    ?>
</aside>
