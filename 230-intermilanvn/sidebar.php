<?php
defined('ABSPATH') || exit;
?>
<aside class="s280-edge" aria-label="Cột phụ">
    <?php
    echo s280_section('Đọc tiếp', s280_post_grid(s280_posts(5, '', 1), 's280-articles-slim'));
    dynamic_sidebar('s280-edge');
    ?>
</aside>
