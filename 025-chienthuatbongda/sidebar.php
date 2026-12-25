<?php
defined('ABSPATH') || exit;
?>
<aside class="s299-beside" aria-label="Cột phụ">
    <?php
    echo s299_section('Đọc tiếp', s299_post_grid(s299_posts(5, '', 1), 's299-articles-slim'));
    dynamic_sidebar('s299-beside');
    ?>
</aside>
