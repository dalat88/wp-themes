<?php
defined('ABSPATH') || exit;
?>
<aside class="s267-beside" aria-label="Cột phụ">
    <?php
    echo s267_section('Đọc tiếp', s267_post_grid(s267_posts(5, '', 1), 's267-articles-slim'));
    dynamic_sidebar('s267-beside');
    ?>
</aside>
