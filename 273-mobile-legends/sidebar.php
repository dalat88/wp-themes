<?php
defined('ABSPATH') || exit;
?>
<aside class="s189-edge" aria-label="Cột phụ">
    <?php
    echo s189_section('Đọc tiếp', s189_post_grid(s189_posts(5, '', 1), 's189-newslist-slim'));
    dynamic_sidebar('s189-edge');
    ?>
</aside>
